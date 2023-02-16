<?php

namespace IPS\firebase\modules\admin\notifications;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (! \defined('\IPS\SUITE_UNIQUE_KEY')) {
    header((isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0').' 403 Forbidden');
    exit;
}

/**
 * Notification
 */
class _notification extends \IPS\firebase\Dispatcher\Controller
{
    /**
     * @brief	Has been CSRF-protected
     */
    public static $csrfProtected = true;

    /**
     * Targets to send a push notification to
     */
    const FIREBASE_TARGET_DEVICES_ALL = 0;

    const FIREBASE_TARGET_DEVICES_SINGLE = 1;

    const FIREBASE_TARGET_TOPIC = 2;

    /**
     * Execute
     *
     * @return	void
     */
    public function execute()
    {
        // Check permissions
        \IPS\Dispatcher::i()->checkAcpPermission('notification_manage');

        // Call parent
        parent::execute();
    }

    /**
     * Send custom notification
     *
     * @return	void
     */
    protected function manage()
    {
        // Set topics array
        $topics = [0 => 'Please add a topic to your Firebase Remote Config'];

        // If our config is setup
        if (\IPS\firebase\Manager\Firebase::i()->factory()) {
            // Get remote config
            $template = \IPS\firebase\Manager\Firebase::i()->factory()->createRemoteConfig()->get();

            // If we have topics
            if ($topic = $template->parameters()['topics']) {
                // Get our topics
                $topics = json_decode(json_decode(json_encode($topic->defaultValue()), true)['value'], true);
            }
        }

        // Create our settings form
        $form = new \IPS\Helpers\Form;

        // Notification
        $form->addHeader('notification_header');
        $form->add(new \IPS\Helpers\Form\Text('notification_title', null, true));
        $form->add(new \IPS\Helpers\Form\TextArea('notification_body', null, true));

        // Notification Target
        $form->addHeader('notification_target_header');
        $form->add(new \IPS\Helpers\Form\Select('notification_target', null, true, ['options' => [self::FIREBASE_TARGET_DEVICES_ALL => 'Send to all devices', self::FIREBASE_TARGET_DEVICES_SINGLE => 'Send to a single device', self::FIREBASE_TARGET_TOPIC => 'Send to a topic'], 'toggles' => [1 => ['notification_token'], 2 => ['notification_topic']]]));
        $form->add(new \IPS\Helpers\Form\Text('notification_token', null, false, [], null, null, null, 'notification_token'));
        $form->add(new \IPS\Helpers\Form\Select('notification_topic', null, false, ['options' => array_combine(array_values($topics), array_values($topics))], null, null, null, 'notification_topic'));

        // Data
        $form->addHeader('notification_data_header');
        $form->add(new \IPS\Helpers\Form\Stack('notification_data', null, false, ['stackFieldType' => 'KeyValue']));

        // Custom buttons
        $form->actionButtons = [];
        $form->addButton('firebase_send_notification', 'submit', null, 'ipsButton ipsButton_primary', ['name' => 'firebase_send_notification', 'value' => 1]);

        // If the form has been submitted
        if ($values = $form->values()) {
            // Format the data
            $data = [];

            // If we have data
            if (\count($values['notification_data'])) {
                // Loop through each element
                foreach ($values['notification_data'] as $element) {
                    // If we have values
                    if (! empty($element['key']) and ! empty($element['value'])) {
                        // Set the return array
                        $data[$element['key']] = $element['value'];
                    }
                }
            }

            // Switch between the targets
            $messageType = null;
            switch ($values['notification_target']) {
                // All devices
                case self::FIREBASE_TARGET_DEVICES_ALL:

                    // Set values
                    $target = \IPS\firebase\Notification\Firebase::FIREBASE_MESSAGE_TYPE_TOKEN;
                    $value = iterator_to_array(\IPS\Db::i()->select('*', 'firebase_users', ['registration_token IS NOT NULL'])->setKeyField('member_id')->setValueField('registration_token'));
                    break;

                    // Just one device
                case self::FIREBASE_TARGET_DEVICES_SINGLE:

                    // Set values
                    $target = \IPS\firebase\Notification\Firebase::FIREBASE_MESSAGE_TYPE_TOKEN;
                    $value = $values['notification_token'];
                    break;

                    // To a topic
                case self::FIREBASE_TARGET_TOPIC:

                    // Set values
                    $target = \IPS\firebase\Notification\Firebase::FIREBASE_MESSAGE_TYPE_TOPIC;
                    $value = $values['notification_topic'];
                    break;
            }

            // Create our notification
            $response = \IPS\firebase\Notification\Firebase::create($values['notification_title'], $values['notification_body'], $data)->withTarget($target, $value)->send();
        }

        // Display
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_send_notification');
        \IPS\Output::i()->cssFiles = array_merge(\IPS\Output::i()->cssFiles, \IPS\Theme::i()->css('notification.css', 'firebase', 'admin'));
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('notifications', 'firebase', 'admin')->notification($form, $response);
    }
}
