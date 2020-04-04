# Push Notifications for Invision Board Board 
#### Powered by Firebase by Google 

A drop-in application built on top of Invision Power Board to allow push notifications to be sent to a Firebase enabled application.     
    
This application works be reading data from your Firebase Realtime Database where FCM Registration Tokens are stored that associate your authenticated users with their devices. These registration tokens are then imported into IPB via a cron task and associated with the member within your IPB community. When a notification is sent from within IPB, all members that subscribe to the specific notification, via the IPB Notification Settings, will receive a push notification to their registered token/device.    
    
Custom notifications can also be sent by admins from within the ACP to a specific FCM Registration Token or a Topic. Users must be subscribed to the chosen topic if that method is used. Available topics are imported into the IPB application via your Firebase Remote Config. Using the Remote Config to manage available topics provides a centralized repository from where all your Firebase connected applications can read and present the possible subscribable topics to the end user without having to update each individual application.    
    
In order to receive Push Notifications from IPB, your mobile/web application must be first configured using the appropriate Firebase Admin SDK. Instructions may be found below for the specific application/project type.    
    
#### Sending a Push Notification Using the Native IPB Notification Class:    
  
    $notification = new \IPS\Notification( \IPS\Application::load('applicationName'), 'notification_key' );    
    $response = \IPS\firebase\Notification\Firebase::createFromNotification( $notification )->send();  
  
#### Sending a Push Notification Using a Custom Content:    
  
    $response = \IPS\firebase\Notification\Firebase::create( 'title', 'body', array( 'key' => 'value' ) )->withTarget( 'token/topic', $token\$topic )->send();  

## Adding Firebase to your iOS Application

> https://firebase.google.com/docs/ios/setup

 
## Adding Firebase to your Android Application

> https://firebase.google.com/docs/android/setup

## Adding Firebase to your Web Application

> https://firebase.google.com/docs/web/setup