# Firebase Notifications for Invision Community

Firebase Notifications sends Invision Community notifications as push notifications to your Firebase-enabled iOS, Android, or web application through Firebase Cloud Messaging (FCM). Your app stores each user's FCM registration token in the Firebase Realtime Database. A scheduled task imports those tokens and links them to community members by email address. When a notification is sent in the community, every member who has turned on push notifications for that notification type receives it on their registered device. Administrators can also send custom push notifications from the ACP.

## Features

- **Push delivery for native notifications**: adds a "Push Notification" option to each member's notification preferences, so members choose which notification types are sent to their device.
- **Registration token import**: a scheduled task (every 5 minutes) reads registration tokens from your Firebase Realtime Database and matches Firebase Authentication users to members by email address.
- **Custom notifications from the ACP**: send a notification with a title, body, and key/value data to all registered devices, a single registration token, or a topic. Topics are loaded from your Firebase Remote Config, so all of your apps can share one list of topics.
- **Account settings**: members see whether they are registered for push notifications, with registration instructions you write, and can unregister.
- **Platform options**: optional Apple (APNs) and Android settings such as priority, time-to-live, collapse key, icon, color, tag, click action, and analytics label.
- **Logs**: a log of sent notifications and responses, with configurable pruning.

## Requirements

- Invision Community 4.x (the application uses the 4.x hook system)
- PHP 8.1 or 8.2
- A Firebase project with Cloud Messaging, Authentication, and Realtime Database
- A Google service account JSON key for the Firebase Admin SDK
- Firebase Remote Config (optional, to provide topics)
- A mobile or web application that registers users with Firebase and stores their FCM registration tokens in the Realtime Database

## Installation

1. Purchase the application from the Invision Community Marketplace, or contact [Deschutes Design Group](https://deschutesdesigngroup.com), and download the application package (`.tar` file).
2. In the Admin Control Panel, go to **System > Site Features > Applications**.
3. Click **Install**, upload the `.tar` file, and follow the prompts.

## Configuration

ACP settings are under the **Firebase** tab.

### Settings

- **Google Service Account**: upload the service account credentials (JSON) for the Firebase Admin SDK from your Firebase project settings.
- **Database Key** and **Database Token Key**: where registration tokens are stored in the Realtime Database. The expected structure is:

  ```json
  { "database_key": { "uid": { "database_token_key": "registration_token" } } }
  ```

- **Notification Title**: the title used for every notification.
- **Registration Instructions**: text shown in a member's account settings explaining how to register for push notifications.
- **Use Apple Configuration** and **Use Android Configuration**: optional platform settings sent with each notification.
- **Analytics Label**: a label for the message's analytics data.

### Other pages

- **Send Notification**: send a custom push notification.
- **Logs**: view sent notifications and set **Prune Settings**.

### Setting up your application

Your mobile or web application must use Firebase to sign users in with the same email address they use in the community, and store each user's FCM registration token in the Realtime Database. See the Firebase setup guides:

- [Add Firebase to your iOS app](https://firebase.google.com/docs/ios/setup)
- [Add Firebase to your Android app](https://firebase.google.com/docs/android/setup)
- [Add Firebase to your web app](https://firebase.google.com/docs/web/setup)

### Sending push notifications from code

Send a native Invision Community notification as a push notification:

```php
$notification = new \IPS\Notification(\IPS\Application::load('applicationName'), 'notification_key');
$response = \IPS\firebase\Notification\Firebase::createFromNotification($notification)->send();
```

Send a custom push notification to a registration token or topic:

```php
$response = \IPS\firebase\Notification\Firebase::create('title', 'body', ['key' => 'value'])
    ->withTarget(\IPS\firebase\Notification\Firebase::FIREBASE_MESSAGE_TYPE_TOPIC, 'topic')
    ->send();
```

## Support

For support, licensing, and other questions, visit [https://deschutesdesigngroup.com](https://deschutesdesigngroup.com).

## License

This is source-available software, free to use. You may install and run it on your own sites and contribute improvements back through issues and pull requests. You may not copy, redistribute, resell, or use any part of it in other works without written permission from Deschutes Design Group LLC. See [LICENSE.md](LICENSE.md) for the full terms.
