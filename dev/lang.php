<?php

$lang = array(

	// Application
	'__app_firebase'	=> "Firebase Notifications",
	'__app_firebase_push' => 'Push Notifications',

	// Modules
	'module__firebase_settings' => 'Settings',

	// Menu
	'menutab__firebase' => 'Firebase',
	'menutab__firebase_icon' => 'google',
	'menu__firebase_settings' => 'Configuration',
	'menu__firebase_settings_settings' => 'Settings',
	'menu__firebase_settings_logs' => 'Logs',

	// Settings
	'member_notifications_firebase' => 'Push Notification',
	'firebase_google_service_account_header' => 'Firebase Project Settings',
	'firebase_google_service_account_message' => 'Once you\'ve create a Web Application project in the Firebase Console, please update the settings below that can be obtain from the Project Console. Additional documentation can be found <a target="_blank" href="https://firebase.google.com/docs/projects/learn-more">here</a>.',
	'firebase_google_service_account_message_error' => 'The Google Service Account credentials you have uploaded are not correct. Please make sure they are Service Account credentials for the Firebase Admin SDK.',
	'firebase_google_service_account' => 'Google Service Account',
	'firebase_google_service_account_desc' => 'Upload your Google Service Account credentials that can be found in your Project Settings. The Service Account must be a "Firebase Admin SDK" account.',
	'firebase_database_header' => 'Database Settings',
	'firebase_database_message' => 'Firebase notifications work by retrieving a list of stored registration tokens in your Firebase Realtime Database. Please fill out the correct database keys below so that Invision Power Board can properly query your database for the registration tokens. Your Realtime Database should be constructed following the schema below:',
	'firebase_database_message_schema' => '<div class="ipsAreaBackground ipsPad"><div class="ipsPad" style="background-color: white;"><span style="font-family:courier new,courier,monospace;">{ "database_key" : [ { "uid" : { "datbase_token_key" : "registration_token" } } ] }</span></div></div>',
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
	'firebase_log_prune_settings' => 'Prune Settings',
);
