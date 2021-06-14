<?php

namespace IPS\firebase\Dispatcher;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Firebase Admin Class Controller
 */
class _Controller extends \IPS\Dispatcher\Controller
{
    /**
     * Perform a check to make sure the factory class can
     * initialize properly. If not, we can't do anything!
     */
    public function execute()
    {
        // Call parent
        parent::execute();

        // If factory hasn't been set up
        if (!\IPS\firebase\Manager\Firebase::i()->factory()) {
            // Show page
            \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_error');
            \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('settings', 'firebase', 'admin')->error();
        }
    }
}
