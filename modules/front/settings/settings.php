<?php

namespace IPS\firebase\modules\front\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Settings
 */
class _settings extends \IPS\Dispatcher\Controller
{
    /**
     * Account Settings
     */
    protected function manage()
    {
        // Determine if the user has signed up
        try {
            // If the factory has been set up
            if ($factory = \IPS\firebase\Manager\Firebase::i()->factory()) {
                // If we have a logged in user
                if (\IPS\Member::loggedIn()->member_id) {
                    // Find user
                    $user = $factory->createAuth()->getUserByEmail(\IPS\Member::loggedIn()->email);

                    // Return our template
                    \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_unregister');
                    \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('settings', 'firebase', 'front')->signedUp($user);
                }
            }

            // Factory not set up
            else {
                // Return our template
                \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_not_configured_error');
                \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('settings', 'firebase', 'front')->notConfigured();
            }
        }

        // Catch any errors
        catch (\Kreait\Firebase\Exception\Auth\UserNotFound $exception) {
            // Return our template
            \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_register');
            \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('settings', 'firebase', 'front')->signupButton(\IPS\Settings::i()->firebase_registration_instructions);
        }
    }
}
