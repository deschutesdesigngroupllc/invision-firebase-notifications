<?php

namespace IPS\firebase\modules\admin\notifications;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * Notification
 */
class _notification extends \IPS\firebase\Dispatcher\Controller
{
	/**
	 * Execute
	 *
	 * @return	void
	 */
	public function execute()
	{
		// Check permissions
		\IPS\Dispatcher::i()->checkAcpPermission( 'notification_manage' );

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
		// Get remote config
		$template = \IPS\firebase\Manager\Firebase::i()->factory()->createRemoteConfig()->get();
		$topics =  json_decode( json_decode( json_encode( $template->parameters()['topics']->defaultValue() ), TRUE )['value'], TRUE );

		// Create our settings form
		$form = new \IPS\Helpers\Form;

		// Notification
		$form->addHeader( 'notification_header' );
		$form->add( new \IPS\Helpers\Form\Text( 'notification_title' ) );
		$form->add( new \IPS\Helpers\Form\TextArea( 'notification_body', NULL, TRUE ) );

		// Notification Target
		$form->addHeader( 'notification_target_header' );
		$form->add( new \IPS\Helpers\Form\YesNo( 'notification_target', FALSE, TRUE, array( 'togglesOn' => array( 'notification_token' ), 'togglesOff' => array( 'notification_topic' ) ) ) );
		$form->add( new \IPS\Helpers\Form\Text( 'notification_token', NULL, FALSE, array(), NULL, NULL, NULL, 'notification_token' ) );
		$form->add( new \IPS\Helpers\Form\Select( 'notification_topic', NULL, FALSE, array( 'options' => array_combine( array_values($topics), array_values($topics) ) ), NULL, NULL, NULL, 'notification_topic' ) );

		// Data
		$form->addHeader( 'notification_data_header' );
		$form->add( new \IPS\Helpers\Form\Stack( 'notification_data', NULL, FALSE, array( 'stackFieldType' => 'KeyValue' ) ) );

		// Custom buttons
		$form->actionButtons = array();
		$form->addButton( 'firebase_send_notification', 'submit', null, 'ipsButton ipsButton_primary', array( 'name' => 'firebase_send_notification', 'value' => 1 ) );

		// If the form has been submitted
		if ( $values = $form->values() )
		{
			// Format the data
			$data = array();

			// If we have data
			if ( \count( $values['notification_data'] ) )
			{
				// Loop through each element
				foreach ( $values['notification_data'] as $element )
				{
					// If we have values
					if ( !empty( $element['key'] ) AND !empty( $element['value'] ) )
					{
						// Set the return array
						$data[$element['key']] = $element['value'];
					}
				}
			}

			// Create our notification
			$notification = new \IPS\firebase\Notification\Firebase();
			$response = $notification->sendCustomNotification( $values['notification_title'], $values['notification_body'], $values['notification_topic'], $values['notification_token'], $data );
		}

		// Display
		\IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack( 'firebase_send_notification' );
		\IPS\Output::i()->output = \IPS\Theme::i()->getTemplate( 'notifications', 'firebase', 'admin' )->notification( $form, $response );
	}
}