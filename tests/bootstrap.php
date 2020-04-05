<?php

include_once __DIR__.'/../interface/vendor/autoload.php';

$classLoader = new \Composer\Autoload\ClassLoader();
$classLoader->addPsr4("IPS\\firebase\\Tests\\", __DIR__, true);
$classMap = array(
	'IPS\\firebase\\Dispatcher\\_Controller' => __DIR__.'/../sources/Dispatcher/Controller.php.php',
	'IPS\\firebase\\Manager\\_Firebase' => __DIR__.'/../sources/Manager/Firebase.php',
	'IPS\\firebase\\Manager\\_Log' => __DIR__.'/../sources/Manager/Log.php',
	'IPS\\firebase\\Notification\\_Firebase' => __DIR__.'/../sources/Notification/Firebase.php'
);
$classLoader->addClassMap( $classMap );
$classLoader->register();
