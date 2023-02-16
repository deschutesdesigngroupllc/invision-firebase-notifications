<?php

namespace IPS\firebase\Notification;

use Kreait\Firebase\Exception\FirebaseException;
use Kreait\Firebase\Exception\InvalidArgumentException;
use Kreait\Firebase\Exception\Messaging\AuthenticationError;
use Kreait\Firebase\Exception\Messaging\MessagingError;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (! \defined('\IPS\SUITE_UNIQUE_KEY')) {
    header((isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0').' 403 Forbidden');
    exit;
}

/**
 * Firebase Notification Class
 */
class _Firebase extends \IPS\Notification
{
    /**
     * The notification title
     *
     * @var null
     */
    protected $title = null;

    /**
     * The notification body
     *
     * @var null
     */
    protected $body = null;

    /**
     * The notification data expressed in a key => value relationship
     *
     * @var array
     */
    protected $data = [];

    /**
     * The type of notification to be sent. Use to construct the notification's
     * target
     *
     * @var int
     */
    protected $type = self::FIREBASE_MESSAGE_TYPE_TOKEN;

    /**
     * An array of tokens to send the notification to. Must use the
     * FIREBASE_MESSAGE_TYPE_TOKEN type.
     *
     * @var array
     */
    protected $tokens = [];

    /**
     * The topic to send the notification to. Must use the
     * FIREBASE_MESSAGE_TYPE_TOPIC type.
     *
     * @var null
     */
    protected $topic = null;

    /**
     * The types of messages that can be sent
     */
    const FIREBASE_MESSAGE_TYPE_TOKEN = 0;

    const FIREBASE_MESSAGE_TYPE_TOPIC = 1;

    /**
     * Firebase constructor
     */
    public function __construct()
    {
    }

    /**
     * Create a Firebase Notification using custom data.
     *
     * @param $title
     * @param $body
     * @param  array  $data
     * @return _Firebase
     */
    public static function create($title, $body, $data = [])
    {
        // Return the object
        $notification = new static();

        // Set our object properties
        $notification->title = $title;
        $notification->body = $body;
        $notification->data = $data;

        // Return the notification
        return $notification;
    }

    /**
     * Create a Firebase Notification from a native IPB notification.
     *
     * @param  \IPS\Notification  $notification
     * @return _Firebase
     */
    public static function createFromNotification(\IPS\Notification $notification)
    {
        // Return the object
        $firebase = new static();

        // Set our notification type
        $firebase->type = self::FIREBASE_MESSAGE_TYPE_TOKEN;

        // Get our notification data
        $data = $firebase->_getNotificationData($notification);

        // Get the notification title and body
        $firebase->title = isset(\IPS\Settings::i()->firebase_notification_title) ? \IPS\Settings::i()->firebase_notification_title : \IPS\Member::loggedIn()->language()->addToStack('firebase_notification_title_default');
        $firebase->body = array_key_exists('title', $data) ? $data['title'] : \IPS\Member::loggedIn()->language()->addToStack('firebase_notification_body_default');
        $url = (array_key_exists('url', $data) and $data['url'] instanceof \IPS\Http\Url) ? $data['url'] : null;

        // Parse the outputs
        \IPS\Member::loggedIn()->language()->parseOutputForDisplay($firebase->title);
        \IPS\Member::loggedIn()->language()->parseOutputForDisplay($firebase->body);

        // If we have a URL
        if ($url) {
            // Compose our data load
            $firebase->data = ['url' => $url->__toString()];
        }

        // If we have recipients
        $recipients = iterator_to_array($notification->recipients);
        if (\count($recipients) > 0) {
            // Get member ids from recipients list
            $member_ids = array_map(
                function ($member) {
                    return $member->member_id;
                },
                $recipients
            );

            // Create where statement
            $where = [];
            $where[] = ['notification_key=?', $notification->key];
            $where[] = \IPS\Db::i()->in('member_id', $member_ids);

            // Fetch the user's preferences for the notification key within our own preference settings
            $preferences = iterator_to_array(\IPS\Db::i()->select('*', 'firebase_notification_preferences', $where)->setKeyField('member_id')->setValueField('preference'));

            // If we have members who want to receive firebase notifications
            if (\count($preferences > 0)) {
                // Find the tokens of the user we want to send a notification to
                $firebase->tokens = iterator_to_array(\IPS\Db::i()->select('*', 'firebase_users', [[\IPS\Db::i()->in('member_id', array_keys($preferences))], ['registration_token IS NOT NULL']])->setKeyField('member_id')->setValueField('registration_token'));
            }
        }

        // Return the notification
        return $firebase;
    }

    /**
     * Sets the notification target to either token or topic and fills
     * in the appropriate tokens/topic object properties.
     *
     * @param $type
     * @param $value
     * @return _Firebase
     */
    public function withTarget($type, $value)
    {
        // Switch between the types
        switch ($type) {
            // Single token
            case self::FIREBASE_MESSAGE_TYPE_TOKEN:

                // Set the type
                $this->type = self::FIREBASE_MESSAGE_TYPE_TOKEN;
                $this->tokens = \is_array($value) ? $value : [$value];
                break;

                // Topic
            case self::FIREBASE_MESSAGE_TYPE_TOPIC:

                // Set the type
                $this->type = self::FIREBASE_MESSAGE_TYPE_TOPIC;
                $this->topic = $value;
                break;
        }

        // Return the object
        return $this;
    }

    /**
     * Send Notification
     *
     * @param  array  $sentTo		Members who have already received a notification and how (same format as the return value) to prevent duplicates
     * @return	array	The members that were notified and how they were notified
     */
    public function send($sentTo = [])
    {
        // Create our message
        $message = $this->_constructNotificationMessage($this->title, $this->body, $this->data);

        // Send the message
        return $this->_sendFirebaseNotifications($message);
    }

    /**
     * Send the Firebase notifications using the injected message.
     *
     * @param  CloudMessage  $message The notification message to send
     * @return array|bool       Return the response or FALSE if failed
     */
    protected function _sendFirebaseNotifications(CloudMessage $message)
    {
        // Try and send the message
        try {
            // Create messaging factory
            $messaging = \IPS\firebase\Manager\Firebase::i()->factory()->createMessaging();

            // Switch between our message types
            switch ($this->type) {
                // Send to a token
                case self::FIREBASE_MESSAGE_TYPE_TOKEN:

                    // Make sure we even have tokens to send to
                    if (\count($this->tokens) > 0) {
                        // Send a multicast message
                        $report = $messaging->sendMulticast($message, $this->tokens);

                        // Walk through our responses
                        foreach ($report->getItems() as $response) {
                            // If the response is a failure
                            if ($response->isFailure()) {
                                // Log the error
                                \IPS\firebase\Manager\Log::log($message, $response->target()->value(), $response->error()->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
                            }

                            // Message was a success
                            else {
                                // Log our notification
                                \IPS\firebase\Manager\Log::log($message, $response->target()->value(), $response->result(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_SUCCESS);
                            }
                        }

                        // If we have failures
                        if ($report->hasFailures()) {
                            // Set the response
                            $response = new MessagingError();
                        }
                    }

                    // Break the switch
                    break;

                    // Send to a topic
                case self::FIREBASE_MESSAGE_TYPE_TOPIC:

                    // Send the notification
                    $response = $messaging->send($message);

                    // Log our notification
                    \IPS\firebase\Manager\Log::log($message, $this->topic, $response, \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_SUCCESS);

                    // Break the switch
                    break;
            }

            // Return the response
            return $response;
        }

        // Catch some exceptions
        catch (AuthenticationError $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
            \IPS\firebase\Manager\Log::log($message, null, $exception->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
        }

        // Invalid arguments
        catch (InvalidArgumentException $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
            \IPS\firebase\Manager\Log::log($message, null, $exception->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
        }

        // Bad message
        catch (MessagingException $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
            \IPS\firebase\Manager\Log::log($message, null, $exception->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
        }

        // General error
        catch (FirebaseException $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
            \IPS\firebase\Manager\Log::log($message, null, $exception->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
        }

        // Catch any other errors
        catch (\Exception $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
            \IPS\firebase\Manager\Log::log($message, null, $exception->getMessage(), \IPS\firebase\Manager\Log::FIREBASE_RESPONSE_ERROR);
        }

        // Return failed send
        return false;
    }

    /**
     * Constructs a new CloudMessage
     *
     * @param  null  $title The title of the message
     * @param  null  $body  The main body content of the message
     * @param  null  $data  [optional] Any optional data to be added to the message
     * @return CloudMessage
     */
    protected function _constructNotificationMessage($title, $body, $data = null)
    {
        // Create our notification
        $notification = Notification::create($title, $body);

        // Compose the notification
        $message = CloudMessage::new()->withNotification($notification);

        // If this is a topic notification
        if ($this->type == self::FIREBASE_MESSAGE_TYPE_TOPIC) {
            // Add the target
            $message = $message->withChangedTarget('topic', $this->topic);
        }

        // Do we have data to add to the notification
        if ($data and ! empty($data)) {
            // Add the data to the message
            $message = $message->withData($data);
        }

        // Get FCM options
        $options = \IPS\Settings::i()->firebase_options_analytics_label != null ? ['analytics_label' => \IPS\Settings::i()->firebase_options_analytics_label] : null;

        // If we want to attach an apple configuration
        if (\IPS\Settings::i()->firebase_device_apple) {
            // Add the apple configuration
            $message = $message->withApnsConfig($this->_addAppleConfiguration($notification, $data, $options));
        }

        // If we want to attach an android configuration
        if (\IPS\Settings::i()->firebase_device_android) {
            // Add the android configuration
            $message = $message->withAndroidConfig($this->_addAndroidConfiguration($notification, $data, $options));
        }

        // If we have FCM options
        if ($options) {
            // Add the FCM options
            $message = $message->withFcmOptions($options);
        }

        // Return our message
        return $message;
    }

    /**
     * Compose an Apple specific configuration
     *
     * @param  Notification  $notification
     * @param  array  $data
     * @param  array  $options
     */
    protected function _addAppleConfiguration(Notification $notification, $data = [], $options = [])
    {
        // Create the config
        $config = [
            'headers' => [
                'apns-priority' => \IPS\Settings::i()->firebase_device_apple_priority,
                'apns-push-type' => \IPS\Settings::i()->firebase_device_apple_push_type,
            ],
            'payload' => [
                'aps' => [
                    'alert' => [
                        'title' => $notification->title(),
                        'body' => $notification->body(),
                    ],
                ],
            ],
        ];

        // Attach headers
        if (\IPS\Settings::i()->firebase_device_apple_collapse != null) {
            // Add header
            $config['headers']['apns-collapse-id'] = \IPS\Settings::i()->firebase_device_apple_collapse;
        }

        // Attach headers
        if (\IPS\Settings::i()->firebase_device_apple_topic != null) {
            // Add header
            $config['headers']['apns-topic'] = \IPS\Settings::i()->firebase_device_apple_topic;
        }

        // Attach headers
        if (\IPS\Settings::i()->firebase_device_apple_expiration != 0) {
            // Add header
            $config['headers']['apns-expiration'] = strtotime('+'.\IPS\Settings::i()->firebase_device_apple_expiration.' days', time());
        }

        // If we have FCM options
        if ($options) {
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
     * @param  array  $data
     * @param  array  $options
     * @return array
     */
    protected function _addAndroidConfiguration(Notification $notification, $data = [], $options = [])
    {
        // Create the config
        $config = [
            'ttl' => \IPS\Settings::i()->firebase_device_android_ttl.'s',
            'priority' => \IPS\Settings::i()->firebase_device_android_priority,
            'notification' => [
                'title' => $notification->title(),
                'body' => $notification->body(),
                'color' => \IPS\Settings::i()->firebase_device_android_color,
            ],
        ];

        // If we have data
        if ($data and ! empty($data)) {
            // Add data
            $config['data'] = $data;
        }

        // Attach options
        if (\IPS\Settings::i()->firebase_device_android_restricted_package_name != null) {
            // Add option
            $config['restricted_package_name'] = \IPS\Settings::i()->firebase_device_android_restricted_package_name;
        }

        // Attach options
        if (\IPS\Settings::i()->firebase_device_android_collapse_key != null) {
            // Add option
            $config['collapse_key'] = \IPS\Settings::i()->firebase_device_android_collapse_key;
        }

        // Attach options
        if (\IPS\Settings::i()->firebase_device_android_clickaction != null) {
            // Add option
            $config['notification']['click_action'] = \IPS\Settings::i()->firebase_device_android_clickaction;
        }

        // Attach options
        if (\IPS\Settings::i()->firebase_device_android_icon != null) {
            // Add option
            $config['notification']['icon'] = \IPS\Settings::i()->firebase_device_android_icon;
        }

        // Attach options
        if (\IPS\Settings::i()->firebase_device_android_tag != null) {
            // Add option
            $config['notification']['tag'] = \IPS\Settings::i()->firebase_device_android_tag;
        }

        // If we have FCM options
        if ($options) {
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
     * @return array                   An array of the notification data.
     *
     * @throws \RuntimeException
     */
    protected function _getNotificationData(\IPS\Notification $notification)
    {
        // Our data
        $data = [];

        // Try and get the notification data
        try {
            // Make our make shift notification
            $inline = new \IPS\Notification\Inline;
            $inline->member = \IPS\Member::loggedIn();
            $inline->notification_app = $notification->app;
            $inline->notification_key = $notification->key;

            // If we have a notification item
            if ($notification->item) {
                // Add the notification item
                $inline->item = $notification->item;
            }

            // Get our email params
            foreach ($notification->emailParams as $param) {
                // If they are a content item
                if ($param instanceof \IPS\Content) {
                    // Get their sub class item
                    $subIdColumn = $param::$databaseColumnId;
                    $inline->item_sub_class = \get_class($param);
                    $inline->item_sub_id = $param->$subIdColumn;
                }
            }

            // Return our data
            $data = $inline->getData();
        }

        // Notification errors
        catch (\RuntimeException $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
        }

        // Catch any other errors
        catch (\OutOfRangeException $exception) {
            // Log the error
            \IPS\Log::log($exception, 'firebase');
        }

        // Return the data
        return $data;
    }
}
