//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

class firebase_hook_notification extends _HOOK_CLASS_
{
    /**
     * Build Matrix
     *
     * @param \IPS\Member $member The member
     *
     * @return \IPS\Helpers\Form\Matrix
     */
    public static function buildMatrix(\IPS\Member $member)
    {
        // Get parent matrix
        $matrix = parent::buildMatrix($member);

        // Get our notification preference data
        $preferences = iterator_to_array(
            \IPS\Db::i()->select(
                '*',
                'firebase_notification_preferences',
                array( 'member_id=?', $member->member_id )
            )
                ->setKeyField('notification_key')
                ->setValueField('preference')
        );

        // Insert new firebase column into the notification matrix
        $matrix->columns[ 'member_notifications_firebase' ] = function ($key) use ($preferences) {
            // Get key name
            $column = trim(preg_replace('/[\[{\(].*[\]}\)]/U', '', $key));

            // Return the yes no form checkbox
            return new \IPS\Helpers\Form\YesNo($key, $preferences[ $column ], false);
        };

        // Return the matrix
        return $matrix;
    }

    /**
     * Save Matrix
     *
     * @param \IPS\Member $member The member
     * @param array       $values Values from matrix
     *
     * @return void
     */
    public static function saveMatrix(\IPS\Member $member, $values)
    {
        // Remove our current notification preferences
        \IPS\Db::i()->delete(
            'firebase_notification_preferences',
            array( 'member_id=?', $member->member_id)
        );

        // Create our insert array
        $insert = array();

        // Loop over the notifications
        foreach ($values['notifications'] as $key => $value) {
            // If the user selected firebase
            if ($value['member_notifications_firebase']) {
                // Add the preference to the insert array
                $insert[] = array(
                    'member_id'         => $member->member_id,
                    'notification_key'  => $key,
                    'preference'        => $value['member_notifications_firebase']
                );
            }
        }

        // Insert the preference
        \IPS\Db::i()->insert('firebase_notification_preferences', $insert);

        // Perform the native save for inline and email, which deletes the current settings
        return parent::saveMatrix($member, $values);
    }

    /**
     * Get available options for an extension
     *
     * @param  \IPS\Member|NULL $member    The member or NULL to get all
     * @param  object           $extension The noticiations extension
     * @return void
     */
    public static function availableOptions($member, $extension)
    {
        // Get the available options
        $options = parent::availableOptions($member, $extension);

        // Get our enabled preferences
        $enabled = iterator_to_array(
            \IPS\Db::i()->select(
                '*',
                'firebase_notification_preferences',
                array( 'member_id=? AND preference=1', $member->member_id )
            )
                ->setKeyField('notification_key')
                ->setValueField('preference')
        );

        // Loop through the array
        foreach ($options as $key => $value) {
            // If we have options
            if ($value['options']) {
                // Add push notifications
                $options[$key]['options']['firebase'] = array(
                    'title' => 'member_notifications_firebase',
                    'value' => empty(array_intersect(array_keys($enabled), $value['notificationTypes'])) ? false : true,
                    'editable' => true
                );
            }
        }

        // Return the options
        return $options;
    }

    /**
     * Get the notification categories to show to a member
     *
     * @param  \IPS\Member $member     The member
     * @param  array       $extensions The notification extensions (passed so we don't have to load it more than once)
     * @return array
     */
    public static function membersOptionCategories(\IPS\Member $member, $extensions)
    {
        // Get categories
        $categories = parent::membersOptionCategories($member, $extensions);

        // Loop through each extension and set icon to google
        foreach ($categories as $key => $value) {
            // If our firebase key exists
            if (array_key_exists('firebase', $value)) {
                // Set the icon as Google
                $categories[$key]['firebase']['icon'] = 'google';
            }
        }

        // Return the categories
        return $categories;
    }

    /**
     * Send Notification
     *
     * Override and send firebase notifications before finishing and
     * sending internal notifications.
     *
     * @param  array $sentTo Members who have already received a notification and how (same format as the return value) to prevent duplicates
     * @return array   The members that were notified and how they were notified
     */
    public function send($sentTo = array())
    {
        // Send the notification first so everything is done DB wise
        $result = parent::send($sentTo);

        // If the application is enabled
        if (\IPS\Application::load('firebase')->enabled) {
            // Try and send a notification
            try {
                // Send the firebase notifications as well
                \IPS\firebase\Notification\Firebase::createFromNotification($this)->send();
            }

            // Catch any errors
            catch (Exception $exception) {
                // Log exception
                \IPS\Log::log($exception, 'firebase');
            }
        }

        // Return the result
        return $result;
    }
}
