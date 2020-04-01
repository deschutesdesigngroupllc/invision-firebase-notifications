<?php

/**
 * @brief		Firebase Notifications Application Class
 * @author		<a href='https://www.deschutesdesigngroup.com'>Deschutes Design Group LLC</a>
 * @copyright	(c) 2019 Deschutes Design Group LLC
 * @package		Invision Community
 * @subpackage	Slack Notifications
 * @since		19 Jun 2019
 * @version
 */

namespace IPS\firebase\Notification;

use \Kreait\Firebase\Messaging\CloudMessage;
use \Kreait\Firebase\Messaging\Notification;
use \Kreait\Firebase\Exception\Messaging\AuthenticationError;
use \Kreait\Firebase\Exception\InvalidArgumentException;
use \Kreait\Firebase\Exception\MessagingException;
use \Kreait\Firebase\Exception\FirebaseException;

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	header( ( isset( $_SERVER['SERVER_PROTOCOL'] ) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden' );
	exit;
}

/**
 * Firebase Notification Class
 */
class _Firebase extends \IPS\Notification
{
	/**
	 * @var The OG Notification
	 */
	protected $notification;

	/**
	 * Firebase Constructor
	 *
	 * @param \IPS\Notification $notification       The notification used to construct the firebase notification
	 */
	public function __construct( \IPS\Notification $notification )
	{
		// Set class properties
		$this->notification = $notification;
	}

	/**
	 * Send Firebase Notifications
	 *
	 * Uses the notification recipient list to compose and send
	 * slack notifications using the recipients slack configuration
	 * from account settings.
	 *
	 * @return array    An array of message paths
	 */
	public function sendFirebaseNotifications()
	{
		// Make sure we have our google service account credentials
		if ( \IPS\firebase\Manager\Firebase::i()->factory() )
		{
			// If we have recipients
			if ( \count( $this->notification->recipients ) > 0 )
			{
				// Get member ids from recipients list
				$member_ids = array_map( function ( $member ) {
					return $member->member_id;
				}, iterator_to_array( $this->notification->recipients ) );

				// Create where statement
				$where = array();
				$where[] = array( 'notification_key=?', $this->notification->key );
				$where[] = \IPS\Db::i()->in( 'member_id', $member_ids );

				// Fetch the user's preferences for the notification key within our own preference settings
				$preferences = iterator_to_array( \IPS\Db::i()->select( '*', 'firebase_notification_preferences', $where )->setKeyField( 'member_id' )->setValueField( 'preference' ) );

				// If we have members who want to receive firebase notifications
				if ( \count( $preferences > 0 ) )
				{
					// Find the tokens of the user we want to send a notification to
					$tokens = iterator_to_array( \IPS\Db::i()->select( '*', 'firebase_users', array( array( \IPS\Db::i()->in( 'member_id', array_keys( $preferences ) ) ), array( 'registration_token IS NOT NULL') ) )->setKeyField( 'member_id' )->setValueField( 'registration_token' ) );

					// If we have any tokens
					if ( \count( $tokens ) > 0 )
					{
						// Loop through our tokens to send a notification
						foreach( $tokens as $member_id => $token )
						{
							// Load the member for the notification
							$member = \IPS\Member::load( $member_id );

							// If we get a member
							if ( $member->member_id )
							{
								// Try and send our notification
								try
								{
									// Get our notification data
									$data = $this->_getNotificationData( $member );

									// Get the notification title and body
									$title = isset( \IPS\Settings::i()->firebase_notification_title ) ? \IPS\Settings::i()->firebase_notification_title : $member->language()->addToStack( 'firebase_notification_title_default' );
									$body = key_exists( 'title', $data ) ? $data['title'] : $member->language()->addToStack( 'firebase_notification_body_default' );
									$url = ( key_exists( 'url', $data ) AND $data['url'] instanceof \IPS\Http\Url ) ? $data['url'] : NULL;

									// Parse the outputs
									$member->language()->parseOutputForDisplay( $title );
									$member->language()->parseOutputForDisplay( $body );

									// Create our notification
									$notification = Notification::create( $title, $body );

									// Compose our data load
									$data = array( 'url' => $url ? $url->__toString() : NULL );
									$options = \IPS\Settings::i()->firebase_options_analytics_label != NULL ? array( 'analytics_label' => \IPS\Settings::i()->firebase_options_analytics_label ) : NULL;

									// Send a notification
									$messaging = \IPS\firebase\Manager\Firebase::i()->factory()->createMessaging();
									$message = CloudMessage::withTarget( 'token', $token )->withNotification( $notification )->withData( $data );

									// If we want to attach an apple configuration
									if ( \IPS\Settings::i()->firebase_device_apple )
									{
										// Add the apple configuration
										$message= $message->withApnsConfig( $this->addAppleConfiguration( $notification, $data, $options ) );
									}

									// If we want to attach an android configuration
									if ( \IPS\Settings::i()->firebase_device_android )
									{
										// Add the android configuration
										$message= $message->withAndroidConfig( $this->addAndroidConfiguration( $notification, $data, $options ) );
									}

									// If we have FCM options
									if ( $options )
									{
										// Add the FCM options
										$message= $message->withFcmOptions( $options );
									}

									// Send message
									$response = $messaging->send( $message );

									// Log our notification
									\IPS\firebase\Manager\Log::log( $message, $response );

									// Return the response
									return $response;
								}

								// Catch some exceptions
								catch ( AuthenticationError $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Authentication Error: %s', $exception->getMessage() ), 'firebase' );
								}

								// Invalid arguments
								catch ( InvalidArgumentException $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Invalid Argument: %s', $exception->getMessage() ), 'firebase' );
								}

								// Bad message
								catch ( MessagingException $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Messaging Error: %s | Code: %s', $exception->getMessage(), $exception->getCode() ), 'firebase' );
								}

								// General error
								catch ( FirebaseException $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Firebase Error: %s', $exception->getMessage() ), 'firebase' );
								}

								// Notification errors
								catch ( \RuntimeException $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Notification Error: %s', $exception ), 'firebase' );
								}

								// Catch any other errors
								catch ( \OutOfRangeException $exception )
								{
									// Log the error
									\IPS\Log::log( sprintf( 'Database Error: %s', $exception ), 'firebase' );
								}

								// Catch any other errors
								catch ( \Exception $exception )
								{
									// Log the error
									\IPS\Log::log( $exception, 'firebase' );
								}
							}
						}
					}
				}
			}
		}
	}

	/**
	 * Compose an Apple specific configuration
	 *
	 * @param  Notification  $notification
	 * @param  array         $data
	 * @param  array         $options
	 */
	protected function addAppleConfiguration( Notification $notification, $data = array(), $options = array() )
	{
		// Create the config
		$config = array(
			'headers' => [
				'apns-priority' => \IPS\Settings::i()->firebase_device_apple_priority,
				'apns-push-type' => \IPS\Settings::i()->firebase_device_apple_push_type,
			],
			'payload' => [
				'aps' => [
					'alert' => [
						'title' => $notification->title(),
						'body' => $notification->body()
					]
				]
			]
		);

		// Attach headers
		if ( \IPS\Settings::i()->firebase_device_apple_collapse != NULL )
		{
			// Add header
			$config['headers']['apns-collapse-id'] = \IPS\Settings::i()->firebase_device_apple_collapse;
		}

		// Attach headers
		if ( \IPS\Settings::i()->firebase_device_apple_topic != NULL )
		{
			// Add header
			$config['headers']['apns-topic'] = \IPS\Settings::i()->firebase_device_apple_topic;
		}

		// Attach headers
		if ( \IPS\Settings::i()->firebase_device_apple_expiration != 0 )
		{
			// Add header
			$config['headers']['apns-expiration'] = strtotime( '+'. \IPS\Settings::i()->firebase_device_apple_expiration . ' days', time() );
		}

		// If we have FCM options
		if ( $options )
		{
			// Add options
			$config['fcm_options'] = $options;
		}

		// Return the config
		return $config;
	}

	/**
	 * Compose an Android specific notification
	 *
	 * @param  Notification  $notification
	 * @param  array         $data
	 * @param  array         $options
	 *
	 * @return array
	 */
	protected function addAndroidConfiguration( Notification $notification, $data = array(), $options = array() )
	{
		// Create the config
		$config = array(
			'ttl' => \IPS\Settings::i()->firebase_device_android_ttl . 's',
			'priority' => \IPS\Settings::i()->firebase_device_android_priority,
			'restricted_package_name' => \IPS\Settings::i()->firebase_device_android_restricted_package_name,
			'collapse_key' => \IPS\Settings::i()->firebase_device_android_collapse_key,
			'notification' => [
				'title' => $notification->title(),
				'body' => $notification->body(),
				'click_action' => \IPS\Settings::i()->firebase_device_android_clickaction,
				'icon' => \IPS\Settings::i()->firebase_device_android_icon,
				'color' => \IPS\Settings::i()->firebase_device_android_color,
				'tag' => \IPS\Settings::i()->firebase_device_android_tag,
			],
			'data' => $data
		);

		// If we have FCM options
		if ( $options )
		{
			// Add options
			$config['fcm_options'] = $options;
		}

		// Return the config
		return $config;
	}

	/**
	 * Get Notification Data
	 *
	 * Build a inline notification helper class that we can use
	 * to help get the notification data, specifically the notification's
	 * item.
	 *
	 * @return	array                   An array of the notification data.
	 * @throws	\RuntimeException
	 */
	protected function _getNotificationData( \IPS\Member $member)
	{
		// Make our make shift notification
		$inline = new \IPS\Notification\Inline;
		$inline->member = $member;
		$inline->notification_app = $this->notification->app;
		$inline->notification_key = $this->notification->key;

		// If we have a notification item
		if ( $this->notification->item )
		{
			// Add the notification item
			$inline->item = $this->notification->item;
		}

		// Get our email params
		foreach( $this->notification->emailParams AS $param )
		{
			// If they are a content item
			if ( $param instanceof \IPS\Content )
			{
				// Get their sub class item
				$subIdColumn = $param::$databaseColumnId;
				$inline->item_sub_class = \get_class( $param );
				$inline->item_sub_id = $param->$subIdColumn;
			}
		}

		// Return our data
		return $inline->getData();
	}
}