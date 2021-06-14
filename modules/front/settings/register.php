<?php

namespace IPS\firebase\modules\front\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Register
 */
class _register extends \IPS\Dispatcher\Controller
{
    /**
     * Show authorization screen
     */
    protected function manage()
    {
    }

    /**
     * Unregisters the user from firebase
     */
    public function unregister()
    {
        // Try and delete the user
        try {
            // Create our auth object and get the user
            $auth = \IPS\firebase\Manager\Firebase::i()->factory()->createAuth();

            // Get the user
            $user = $auth->getUserByEmail(\IPS\Member::loggedIn()->email);

            // Get our database
            $database = \IPS\firebase\Manager\Firebase::i()->factory()->createDatabase();
            $reference = $database->getReference(\IPS\Settings::i()->firebase_database_key . DIRECTORY_SEPARATOR . $user->uid);

            // If the snap shot has data
            if ($reference->getSnapshot()->exists()) {
                // Delete the token
                $reference->remove();
            }

            // Delete the user
            $auth->deleteUser($user->uid);

            // Redirect
            \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=core&module=system&controller=settings', 'front', 'settings'), 'firebase_unregister_redirect');
        }

        // Catch our exceptions
        catch (\Exception $exception) {
            // Logging
            \IPS\Log::log($exception->getMessage(), 'firebase');
        }
    }
}
