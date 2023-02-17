<?php

$lang = array(

	// Application
	'__app_firebase'	=> "Firebase Notifications",
	'__app_firebase_push' => 'Push Notifications',

	// Modules
	'module__firebase_settings' => 'Settings',

	// ACP Restrictions
	'r__notification' => 'Notifications',
	'r__notification_manage' => 'Can send a push notification?',
	'r__logs' => 'Logs',
	'r__logs_manage' => 'Can view logs?',
	'r__logs_prune_settings' => 'Can adjust prune settings?',

	// Menu
	'menutab__firebase' => 'Firebase',
	'menutab__firebase_icon' => 'google',
	'menu__firebase_settings' => 'Configuration',
	'menu__firebase_settings_settings' => 'Settings',
	'menu__firebase_settings_logs' => 'Logs',
	'menu__firebase_notifications' => 'Notifications',
	'menu__firebase_notifications_notification' => 'Send Notification',

	// Settings
	'member_notifications_firebase' => 'Push Notification',
	'firebase_google_service_account_header' => 'Firebase Project Settings',
	'firebase_google_service_account_message' => 'Once you\'ve create a Web Application project in the Firebase Console, please update the settings below that can be obtain from the Project Console. Additional documentation can be found <a target="_blank" href="https://firebase.google.com/docs/projects/learn-more">here</a>.',
	'firebase_google_service_account_message_error' => 'The Google Service Account credentials you have uploaded are not correct. Please make sure they are Service Account credentials for the Firebase Admin SDK.',
	'firebase_google_service_account' => 'Google Service Account',
	'firebase_google_service_account_desc' => 'Upload your Google Service Account credentials that can be found in your Project Settings. The Service Account must be a "Firebase Admin SDK" account.',
	'firebase_database_header' => 'Database Settings',
	'firebase_database_message' => 'Firebase notifications work by retrieving a list of stored registration tokens in your Firebase Realtime Database. Please fill out the correct database keys below so that Invision Power Board can properly query your database for the registration tokens. Your Realtime Database should be constructed following the schema below:',
	'firebase_database_message_schema' => '<div class="ipsAreaBackground ipsPad"><div class="ipsPad" style="background-color: white;"><span style="font-family:courier new,courier,monospace;">{ "database_key" : [ { "uid" : { "database_token_key" : "registration_token" } } ] }</span></div></div>',
	'firebase_database_key' => 'Database Key',
	'firebase_database_key_desc' => 'Please enter the database key where the list of registration tokens is stored in.',
	'firebase_database_column_key' => 'Database Token Key',
	'firebase_database_column_key_desc' => 'Please enter the key within the database associated with the stored registration token.',
	'firebase_notification_header' => 'Notification Settings',
	'firebase_notification_title_default' => 'Invision Power Board Notification',
	'firebase_notification_body_default' => 'You have received a new notification.',
	'firebase_notification_title' => 'Notification Title',
	'firebase_notification_title_desc' => 'The title that will be at the top of every notification.',
	'firebase_registration_instructions_header' => 'Registration Settings',
	'firebase_registration_instructions_message' => 'When you enable this application, a tab will appear in the user\'s Account Settings with a description of whether or not they are currently registered for notifications through the Firebase Application. If they are not currently registered, you can provide them instructions on how to register below.',
	'firebase_registration_instructions' => 'Registration Instructions',
	'firebase_device_header' => 'Device Specific Settings',
	'firebase_device_message' => 'Notifications can include specific configurations for individual targets such as Android and iPhone that may be leveraged from within your Firebase application.',
	'firebase_device_apple' => 'Use Apple Configuration',
	'firebase_device_apple_desc' => 'Include configuration settings for the Apple Push Notification Service (APNS).',
	'firebase_device_apple_priority' => 'Priority',
	'firebase_device_apple_priority_desc' => 'The priority of the notification. Specify 10 to send the notification immediately. Specify 5 to send the notification based on power considerations on the user’s device.',
	'firebase_device_android' => 'Use Android Configuration',
	'firebase_device_android_desc' => 'Include configuration settings for Android Notifications.',
	'firebase_device_android_ttl' => 'Time-To-Live',
	'firebase_device_android_ttl_desc' => 'How long (in seconds) the message should be kept in FCM storage if the device is offline. The maximum time to live supported is 4 weeks, and the default value is 4 weeks if not set.',
	'firebase_device_android_clickaction' => 'Click Action',
	'firebase_device_android_clickaction_desc' => 'The action associated with a user click on the notification. If specified, an activity with a matching intent filter is launched when a user clicks on the notification.',
	'firebase_device_android_priority' => 'Priority',
	'firebase_device_android_priority_desc' => 'The notification priority',
	'firebase_device_android_restricted_package_name' => 'Restricted Package Name',
	'firebase_device_android_restricted_package_name_desc' => 'Package name of the application where the registration token must match in order to receive the message.',
	'firebase_device_android_icon' => 'Icon',
	'firebase_device_android_icon_desc' => 'The notification\'s icon. Sets the notification icon to myicon for drawable resource myicon. If you don\'t send this key in the request, FCM displays the launcher icon specified in your app manifest.',
	'firebase_device_android_color' => 'Color',
	'firebase_device_android_color_desc' => 'The notification\'s icon color, expressed in #rrggbb format.',
	'firebase_device_android_tag' => 'Tag',
	'firebase_device_android_tag_desc' => 'Identifier used to replace existing notifications in the notification drawer. If not specified, each request creates a new notification. If specified and a notification with the same tag is already being shown, the new notification replaces the existing one in the notification drawer.',
	'firebase_options_header' => 'Additional Options',
	'firebase_options_analytics_label' => 'Analytics Label',
	'firebase_options_analytics_label_desc' => 'Label associated with the message\'s analytics data.',
	'firebase_device_apple_topic' => 'Topic',
	'firebase_device_apple_topic_desc' => 'The topic for the notification. In general, the topic is your app’s bundle ID, but it may have a suffix based on the push notification’s type.',
	'firebase_device_apple_expiration' => 'Expiration',
	'firebase_device_apple_expiration_desc' => 'The date at which the notification is no longer valid. Please enter the number of days beyond when the notification is sent to expire the notification. Enter 0 to send the notification once.',
	'firebase_device_apple_collapse' => 'Collapse ID',
	'firebase_device_apple_collapse_desc' => 'An identifier you use to coalesce multiple notifications into a single notification for the user. Typically, each notification request causes a new notification to be displayed on the user’s device. When sending the same notification more than once, use the same value in this header to coalesce the requests. The value of this key must not exceed 64 bytes.',
	'firebase_device_android_collapse_key' => 'Collapse Key',
	'firebase_device_android_collapse_key_desc' => 'An identifier of a group of messages that can be collapsed, so that only the last message gets sent when delivery can be resumed. A maximum of 4 different collapse keys is allowed at any given time.',
	'firebase_device_apple_push_type' => 'Push Type',
	'firebase_device_apple_push_type_desc' => 'The value of this field must accurately reflect the contents of your notification’s payload. If there is a mismatch, or if the header is missing on required systems, APNs may return an error, delay the delivery of the notification, or drop it altogether. More information <a target="_blank" href="https://developer.apple.com/documentation/usernotifications/setting_up_a_remote_notification_server/sending_notification_requests_to_apns">here</a>.',

	// Notifications
	'firebase_send_notification' => 'Send Push Notification',
	'notification_header' => 'Notification',
	'notification_title' => 'Title',
	'notification_title_desc' => 'The title of the notification, shown at the top. Leave blank to use the standard notification title in the settings.',
	'notification_body' => 'Content',
	'notification_body_desc' => 'The main body of the notification.',
	'notification_target_header' => 'Target',
	'notification_target' => 'Target',
	'notification_target_desc' => 'Send this notification to all devices, a single device or a subscription topic.',
	'notification_token' => 'Registration Token',
	'notification_token_desc' => 'Send the push notification to a specific device using their registration token.',
	'notification_topic' => 'Topic',
	'notification_topic_desc' => 'Send the push notification to users subscribed to a specific to topic. Leave blank to send to all users.',
	'notification_sent_successful' => 'Your notification has been successfully sent.',
	'notification_sent_error' => 'There was an error while trying to send some of the notification. Please check your system logs for more information. Notifications are sent in batches. Some may have been successful while others may have failed.',
	'notification_data_header' => 'Data',
	'notification_data' => 'Data',
	'notification_data_desc' => 'Add key/value data to send with the notification.',
	'notification_all' => 'All Devices',
	'notification_all_desc' => 'Check to send notification to all registered devices. Leave unchecked to choose between an individual device or topic.',

	// Notifications 4.5
	'push_notifications_enabled' => 'Push Notifications',
	'push_notifications_enabled_desc' => 'Receive push notifications for this notification on your mobile device.',

	// Unregister
	'firebase_unregister_redirect' => 'You have been successfully unregistered for notifications. Please visit your Account Settings to re-register.',
	'firebase_unregister_signedup' => 'You are currently signed up to receive push notifications.',
	'firebase_unregister' => 'Unregister for Push Notifications',

	// Register
	'firebase_authorization' => 'Registration Authorization',
	'firebase_authorization_desc' => 'Allow this website to create an account on your behalf to receive notifications.',
	'firebase_authorization_message' => 'Our notification app would like access to:',
	'firebase_authorize' => 'Authorize Registration',
	'firebase_cancel' => 'Cancel',
	'firebase_registration_success' => 'You have been successfully signed up to receive notifications.',
	'firebase_register' => 'Register for Push Notifications',

	// Not Configured
	'firebase_not_configured' => 'Push Notifications have not been set up yet. Please contact a site administrator.',
	'firebase_not_configured_error' => 'Error',

	// Notifications
	'notifications__firebase_TestNotification' => 'Firebase Notifications',
	'notifications__system_notification' => 'System Notifications',
	'notifications__system_notification_text' => 'This is a test notification',
	'mailsub__firebase_notification_system_notification' => 'Firebase System Notification',

	// Tasks
	'task__updateRegistrationTokens' => 'Searches the Firebase Database for users and their registration tokens, storing them locally here.',
	'task__pruneLogs' => 'Removes the notification logs.',

	// Logs
	'firebase_logs' => 'Logs',
	'firebase_log' => 'Log',
	'log_notification' => 'Notification',
	'log_response' => 'Response',
	'log_recipient' => 'Recipient',
	'log_status' => 'Status',
	'firebase_log_prune_settings' => 'Prune Settings',

	// Errors
	'firebase_error' => 'Error',
	'firebase_factory_error' => 'Your Firebase account has not been set up properly. Please make sure a valid Google Service Account has been uploaded on the Settings page.',

	// File Storage
	'filestorage__firebase_GoogleServiceAccount' => 'Google Service Account',
);
