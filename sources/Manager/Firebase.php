<?php

namespace IPS\firebase\Manager;

use Kreait\Firebase\Exception\InvalidArgumentException;
use Kreait\Firebase\Factory;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Firebase Manager Class
 */
class _Firebase extends \IPS\Patterns\Singleton
{
    /**
     * Base factory
     *
     * @var
     */
    protected $factory;

    /**
     * Constructor
     */
    public function __construct()
    {
        // Get our google service account
        $config_url = \IPS\Settings::i()->firebase_google_service_account;
        $config = $config_url && isset($config_url) ? \IPS\File::get('firebase_GoogleServiceAccount', $config_url) : null;

        // If we have a config
        if ($config) {
            // Try and create the factory
            try {
                // Setup for firebase factory
                $this->factory = ( new Factory() )->withServiceAccount($config->configuration['dir'] . DIRECTORY_SEPARATOR . $config->container . DIRECTORY_SEPARATOR . $config->filename);
            }

            // Unable to set up factory
            catch (InvalidArgumentException $exception) {
            }
        }
    }

    /**
     * Used to return our Firebase factory or FALSE if it cannot
     * be created.
     *
     * @return bool|Factory
     */
    public function factory($serviceAccount = null)
    {
        // If we want to use a custom service account
        if ($serviceAccount) {
            // Reset the factory
            $this->factory = ( new Factory() )->withServiceAccount($serviceAccount);
        }

        // If we have a factory
        if ($this->factory) {
            // Return the factory
            return $this->factory;
        }

        // Factory not initialized
        return false;
    }
}
