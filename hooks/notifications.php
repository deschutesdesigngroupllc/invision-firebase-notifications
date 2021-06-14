//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

class firebase_hook_notifications extends _HOOK_CLASS_
{
    /**
     * Options: Index
     *
     * @param  string $extensionKey The extension key
     * @param  object $extension    The extension
     * @return void
     */
    protected function _optionsType($extensionKey, $extension)
    {
        // Get the form
        $form = \IPS\Notification::membersTypeForm(\IPS\Member::loggedIn(), $extension);

        // If the form was submitted
        if ($form === true) {
            // Get post data
            $values = $_POST;

            // Get the available options for the extensions
            if ($options = \IPS\Notification::availableOptions(\IPS\Member::loggedIn(), $extension)) {
                // Loop through the options
                foreach ($options as $extensionKey => $extensionConfig) {
                    // See if the firebase value is in the values
                    $notificationValue = !array_key_exists('firebase', $values["notifications_{$extensionKey}"]) ? 0 : 1;

                    // Loop through the notification types
                    foreach ($extensionConfig['notificationTypes'] as $notificationKey) {
                        // If firebase is enabled
                        \IPS\Db::i()->insert(
                            'firebase_notification_preferences',
                            array(
                            'member_id'         => \IPS\Member::loggedIn()->member_id,
                            'notification_key'  => $notificationKey,
                            'preference'        => $notificationValue
                            ),
                            true
                        );
                    }
                }
            }
        }

        // Return parent
        return parent::_optionsType($extensionKey, $extension);
    }
}
