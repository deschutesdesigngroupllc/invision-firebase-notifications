<?php

namespace IPS\firebase\modules\admin\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */

use Kreait\Firebase\Factory;

if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * Settings
 */
class _settings extends \IPS\Dispatcher\Controller
{
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
		// Check permissions
		\IPS\Dispatcher::i()->checkAcpPermission( 'settings_manage' );

		// Call parent
		parent::execute();
	}

	/**
	 * Manage Firebase Settings
	 *
	 * @return	void
	 */
	protected function manage()
	{
		// Create our settings form
		$form = new \IPS\Helpers\Form;

		// Add fields
		$form->addHeader( 'firebase_google_service_account_header' );
		$form->addMessage( 'firebase_google_service_account_message' );
		$config_url = \IPS\Settings::i()->firebase_google_service_account;
		$config = $config_url && isset( $config_url ) ? \IPS\File::get( 'firebase_GoogleServiceAccount', $config_url ) : NULL;
		$form->add( new \IPS\Helpers\Form\Upload( 'firebase_google_service_account', $config, TRUE, array( 'multiple' => FALSE, 'storageExtension' => 'firebase_GoogleServiceAccount', 'storageExtension' => 'firebase', 'allowedFileTypes' => array( 'json' ), 'maxFileSize' => 5, 'checkImage' => FALSE, 'obscure' => FALSE ), function ($file) {

			// Validate uploaded JSON
			if ( !\IPS\firebase\Manager\Firebase::i()->factory() instanceof Factory )
			{
				// Throw error
				throw new \DomainException('firebase_google_service_account_message_error');
			}
		} ) );

		// Database settings
		$form->addHeader( 'firebase_database_header' );
		$form->addMessage( 'firebase_database_message' );
		$form->addMessage( 'firebase_database_message_schema' );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_database_key', \IPS\Settings::i()->firebase_database_key, TRUE, array( 'placeholder' => 'database_key' ) ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_database_column_key', \IPS\Settings::i()->firebase_database_column_key, TRUE, array( 'placeholder' => 'database_token_key' ) ) );

		// Notification Settings
		$form->addHeader( 'firebase_notification_header' );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_notification_title', \IPS\Settings::i()->firebase_notification_title, TRUE ) );

		// Instruction Settings
		$form->addHeader( 'firebase_registration_instructions_header' );
		$form->addMessage( 'firebase_registration_instructions_message' );
		$form->add( new \IPS\Helpers\Form\Editor( 'firebase_registration_instructions', \IPS\Settings::i()->firebase_registration_instructions, FALSE, array( 'app' => 'firebase', 'key' => 'RegistrationInstructions', 'autoSaveKey' => 'firebase_registration_instructions', 'attachIds' => array( 1, NULL, NULL ) ) ) );

		// Device Specific Settings
		$form->addHeader( 'firebase_device_header' );
		$form->addMessage( 'firebase_device_message' );
		$form->add( new \IPS\Helpers\Form\YesNo( 'firebase_device_apple', \IPS\Settings::i()->firebase_device_apple, TRUE, array( 'togglesOn' => array( 'firebase_device_apple_priority', 'firebase_device_apple_topic', 'firebase_device_apple_expiration', 'firebase_device_apple_collapse', 'firebase_device_apple_push_type' ) ) ) );
		$form->add( new \IPS\Helpers\Form\Number( 'firebase_device_apple_priority', \IPS\Settings::i()->firebase_device_apple_priority, FALSE, array( 'min' => 5, 'max' => 10 ), NULL, NULL, NULL, 'firebase_device_apple_priority' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_apple_topic', \IPS\Settings::i()->firebase_device_apple_topic, FALSE, array(), NULL, NULL, NULL, 'firebase_device_apple_topic' ) );
		$form->add( new \IPS\Helpers\Form\Number( 'firebase_device_apple_expiration', \IPS\Settings::i()->firebase_device_apple_expiration, FALSE, array( 'min' => 0 ), NULL, NULL, NULL, 'firebase_device_apple_expiration' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_apple_collapse', \IPS\Settings::i()->firebase_device_apple_collapse, FALSE, array(), NULL, NULL, NULL, 'firebase_device_apple_collapse' ) );
		$form->add( new \IPS\Helpers\Form\Select( 'firebase_device_apple_push_type', \IPS\Settings::i()->firebase_device_apple_push_type, FALSE, array( 'options' => array( 'alert' => 'Alert', 'background' => 'Background', 'voip' => 'VOIP', 'complication' => 'Complication', 'fileprovider' => 'File Provider', 'mdm' => 'MDM' ) ), NULL, NULL, NULL, 'firebase_device_apple_push_type' ) );
		$form->add( new \IPS\Helpers\Form\YesNo( 'firebase_device_android', \IPS\Settings::i()->firebase_device_android, TRUE, array( 'togglesOn' => array( 'firebase_device_android_ttl', 'firebase_device_android_clickaction', 'firebase_device_android_priority', 'firebase_device_android_restricted_package_name', 'firebase_device_android_icon', 'firebase_device_android_color', 'firebase_device_android_tag', 'firebase_device_android_collapse_key' ) ) ) );
		$form->add( new \IPS\Helpers\Form\Select( 'firebase_device_android_priority', \IPS\Settings::i()->firebase_device_android_priority, FALSE, array( 'options' => array( 'normal' => 'NORMAL', 'high' => 'HIGH' ) ), NULL, NULL, NULL, 'firebase_device_android_priority' ) );
		$form->add( new \IPS\Helpers\Form\Number( 'firebase_device_android_ttl', \IPS\Settings::i()->firebase_device_android_ttl, FALSE, array( 'min' => 0, 'max' => 2419200 ), NULL, NULL, NULL, 'firebase_device_android_ttl' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_android_restricted_package_name', \IPS\Settings::i()->firebase_device_android_restricted_package_name, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_restricted_package_name' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_android_clickaction', \IPS\Settings::i()->firebase_device_android_clickaction, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_clickaction' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_android_icon', \IPS\Settings::i()->firebase_device_android_icon, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_icon' ) );
		$form->add( new \IPS\Helpers\Form\Color( 'firebase_device_android_color', \IPS\Settings::i()->firebase_device_android_color, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_color' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_android_tag', \IPS\Settings::i()->firebase_device_android_tag, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_tag' ) );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_device_android_collapse_key', \IPS\Settings::i()->firebase_device_android_collapse_key, FALSE, array(), NULL, NULL, NULL, 'firebase_device_android_collapse_key' ) );

		// Additional Options
		$form->addHeader( 'firebase_options_header' );
		$form->add( new \IPS\Helpers\Form\Text( 'firebase_options_analytics_label', \IPS\Settings::i()->firebase_options_analytics_label, FALSE ) );

		// If the form has been submitted
		if ( $values = $form->values() )
		{
			// Claim attachments
			\IPS\File::claimAttachments( 'firebase_registration_instructions', 1 );

			// Save settings
			$form->saveAsSettings( $values );
		}

		// Display
		\IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'settings' );
		\IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'settings', 'firebase', 'admin' )->settings( $form );
	}
}