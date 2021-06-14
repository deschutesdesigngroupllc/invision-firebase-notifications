<?php

namespace IPS\firebase\modules\admin\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Settings
 */
class _settings extends \IPS\Dispatcher\Controller
{
    /**
     * @brief Has been CSRF-protected
     */
    public static $csrfProtected = true;

    /**
     * Execute
     *
     * @return void
     */
    public function execute()
    {
        // Check permissions
        \IPS\Dispatcher::i()->checkAcpPermission('settings_manage');

        // Call parent
        parent::execute();
    }

    /**
     * Manage Firebase Settings
     *
     * @return void
     */
    protected function manage()
    {
        // Create our settings form
        $form = new \IPS\Helpers\Form;

        // Add fields
        $form->addHeader('firebase_google_service_account_header');
        $form->addMessage('firebase_google_service_account_message');
        $config_url = \IPS\Settings::i()->firebase_google_service_account;
        $config = $config_url && isset($config_url) ? \IPS\File::get('firebase_GoogleServiceAccount', $config_url) : null;
        $form->add(
            new \IPS\Helpers\Form\Upload(
                'firebase_google_service_account',
                $config,
                true,
                array( 'multiple' => false, 'storageExtension' => 'firebase_GoogleServiceAccount', 'allowedFileTypes' => array( 'json' ), 'maxFileSize' => 5, 'checkImage' => false, 'obscure' => false ),
                function ($file) {

                    //TODO: Finish GSA Validation
                }
            )
        );

        // Database settings
        $form->addHeader('firebase_database_header');
        $form->addMessage('firebase_database_message');
        $form->addMessage('firebase_database_message_schema');
        $form->add(new \IPS\Helpers\Form\Text('firebase_database_key', \IPS\Settings::i()->firebase_database_key, true, array( 'placeholder' => 'database_key' )));
        $form->add(new \IPS\Helpers\Form\Text('firebase_database_column_key', \IPS\Settings::i()->firebase_database_column_key, true, array( 'placeholder' => 'database_token_key' )));

        // Notification Settings
        $form->addHeader('firebase_notification_header');
        $form->add(new \IPS\Helpers\Form\Text('firebase_notification_title', \IPS\Settings::i()->firebase_notification_title, true));

        // Instruction Settings
        $form->addHeader('firebase_registration_instructions_header');
        $form->addMessage('firebase_registration_instructions_message');
        $form->add(new \IPS\Helpers\Form\Editor('firebase_registration_instructions', \IPS\Settings::i()->firebase_registration_instructions, false, array( 'app' => 'firebase', 'key' => 'RegistrationInstructions', 'autoSaveKey' => 'firebase_registration_instructions', 'attachIds' => array( 1, null, null ) )));

        // Device Specific Settings
        $form->addHeader('firebase_device_header');
        $form->addMessage('firebase_device_message');
        $form->add(new \IPS\Helpers\Form\YesNo('firebase_device_apple', \IPS\Settings::i()->firebase_device_apple, true, array( 'togglesOn' => array( 'firebase_device_apple_priority', 'firebase_device_apple_topic', 'firebase_device_apple_expiration', 'firebase_device_apple_collapse', 'firebase_device_apple_push_type' ) )));
        $form->add(new \IPS\Helpers\Form\Number('firebase_device_apple_priority', \IPS\Settings::i()->firebase_device_apple_priority, false, array( 'min' => 5, 'max' => 10 ), null, null, null, 'firebase_device_apple_priority'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_apple_topic', \IPS\Settings::i()->firebase_device_apple_topic, false, array(), null, null, null, 'firebase_device_apple_topic'));
        $form->add(new \IPS\Helpers\Form\Number('firebase_device_apple_expiration', \IPS\Settings::i()->firebase_device_apple_expiration, false, array( 'min' => 0 ), null, null, null, 'firebase_device_apple_expiration'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_apple_collapse', \IPS\Settings::i()->firebase_device_apple_collapse, false, array(), null, null, null, 'firebase_device_apple_collapse'));
        $form->add(new \IPS\Helpers\Form\Select('firebase_device_apple_push_type', \IPS\Settings::i()->firebase_device_apple_push_type, false, array( 'options' => array( 'alert' => 'Alert', 'background' => 'Background', 'voip' => 'VOIP', 'complication' => 'Complication', 'fileprovider' => 'File Provider', 'mdm' => 'MDM' ) ), null, null, null, 'firebase_device_apple_push_type'));
        $form->add(new \IPS\Helpers\Form\YesNo('firebase_device_android', \IPS\Settings::i()->firebase_device_android, true, array( 'togglesOn' => array( 'firebase_device_android_ttl', 'firebase_device_android_clickaction', 'firebase_device_android_priority', 'firebase_device_android_restricted_package_name', 'firebase_device_android_icon', 'firebase_device_android_color', 'firebase_device_android_tag', 'firebase_device_android_collapse_key' ) )));
        $form->add(new \IPS\Helpers\Form\Select('firebase_device_android_priority', \IPS\Settings::i()->firebase_device_android_priority, false, array( 'options' => array( 'normal' => 'NORMAL', 'high' => 'HIGH' ) ), null, null, null, 'firebase_device_android_priority'));
        $form->add(new \IPS\Helpers\Form\Number('firebase_device_android_ttl', \IPS\Settings::i()->firebase_device_android_ttl, false, array( 'min' => 0, 'max' => 2419200 ), null, null, null, 'firebase_device_android_ttl'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_android_restricted_package_name', \IPS\Settings::i()->firebase_device_android_restricted_package_name, false, array(), null, null, null, 'firebase_device_android_restricted_package_name'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_android_clickaction', \IPS\Settings::i()->firebase_device_android_clickaction, false, array(), null, null, null, 'firebase_device_android_clickaction'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_android_icon', \IPS\Settings::i()->firebase_device_android_icon, false, array(), null, null, null, 'firebase_device_android_icon'));
        $form->add(new \IPS\Helpers\Form\Color('firebase_device_android_color', \IPS\Settings::i()->firebase_device_android_color, false, array(), null, null, null, 'firebase_device_android_color'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_android_tag', \IPS\Settings::i()->firebase_device_android_tag, false, array(), null, null, null, 'firebase_device_android_tag'));
        $form->add(new \IPS\Helpers\Form\Text('firebase_device_android_collapse_key', \IPS\Settings::i()->firebase_device_android_collapse_key, false, array(), null, null, null, 'firebase_device_android_collapse_key'));

        // Additional Options
        $form->addHeader('firebase_options_header');
        $form->add(new \IPS\Helpers\Form\Text('firebase_options_analytics_label', \IPS\Settings::i()->firebase_options_analytics_label, false));

        // If the form has been submitted
        if ($values = $form->values()) {
            // Claim attachments
            \IPS\File::claimAttachments('firebase_registration_instructions', 1);

            // Save settings
            $form->saveAsSettings($values);
        }

        // Display
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('settings');
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('settings', 'firebase', 'admin')->settings($form);
    }
}
