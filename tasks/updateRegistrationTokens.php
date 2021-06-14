<?php
/**
 * @brief      updateRegistrationTokens Task
 * @author     <a href='https://www.invisioncommunity.com'>Invision Power Services, Inc.</a>
 * @copyright  (c) Invision Power Services, Inc.
 * @license    https://www.invisioncommunity.com/legal/standards/
 * @package    Invision Community
 * @subpackage firebase
 * @since      25 Mar 2020
 */

namespace IPS\firebase\tasks;

/* To prevent PHP errors (extending class does not exist) revealing path */

use Kreait\Firebase\Exception\Database\UnsupportedQuery;

if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * updateRegistrationTokens Task
 */
class _updateRegistrationTokens extends \IPS\Task
{
    /**
     * Execute
     *
     * If ran successfully, should return anything worth logging. Only log something
     * worth mentioning (don't log "task ran successfully"). Return NULL (actual NULL, not '' or 0) to not log (which will be most cases).
     * If an error occurs which means the task could not finish running, throw an \IPS\Task\Exception - do not log an error as a normal log.
     * Tasks should execute within the time of a normal HTTP request.
     *
     * @return mixed   Message to log or NULL
     * @throws \IPS\Task\Exception
     */
    public function execute()
    {
        // If our factory is good
        if (\IPS\firebase\Manager\Firebase::i()->factory()) {
            // Track how many members we update
            $updatesPerformed = 0;

            // Load our signed up users
            $auth = \IPS\firebase\Manager\Firebase::i()->factory()->createAuth();
            $users = $auth->listUsers();

            // Put them in an array
            $users = array_map(
                function (\Kreait\Firebase\Auth\UserRecord $user) {
                    return $user;
                },
                iterator_to_array($users)
            );

            // If we have signed up users
            if (\count($users) > 0) {
                // Make sure we have our database keys stored
                if (isset(\IPS\Settings::i()->firebase_database_key) and isset(\IPS\Settings::i()->firebase_database_column_key)) {
                    // Try to update the users database
                    try {
                        // Load our database of registration tokens
                        $database = \IPS\firebase\Manager\Firebase::i()->factory()->createDatabase();
                        $snapshot = $database->getReference(\IPS\Settings::i()->firebase_database_key)->getSnapshot();
                        $tokens = $snapshot->getValue();

                        // If we have any data in the snapshot
                        if ($snapshot->exists()) {
                            // Loop through the users
                            foreach ($users as $user) {
                                // Try and load the local member
                                $member = \IPS\Member::load($user->email, 'email');

                                // If we have a member
                                if ($member->member_id) {
                                    // Look for their registration token
                                    if (array_key_exists($user->uid, $tokens)) {
                                        // Get their token
                                        $token = $tokens[$user->uid][\IPS\Settings::i()->firebase_database_column_key];

                                        // Update our database with their registration token
                                        \IPS\Db::i()->insert('firebase_users', array( 'member_id' => $member->member_id, 'firebase_uid' => $user->uid, 'registration_token' => $token ), true);

                                        // Add to updates
                                        $updatesPerformed++;
                                    }
                                }
                            }
                        }
                    }

                        // Catch any errors
                    catch (UnsupportedQuery $exception) {
                        // Throw exception
                        throw new \IPS\Task\Exception($this, sprintf('Unsupported Query: %@', $exception->getQuery()->__toString()));
                    }

                        // Catch database errors
                    catch (\IPS\Db\Exception $exception) {
                        // Throw exception
                        throw new \IPS\Task\Exception($this, sprintf('Database Exception: %@', $exception->getMessage()));
                    }
                }
            }

            // Return the results
            return sprintf('Firebase User Updates Performed: %d', $updatesPerformed);
        }

        // Firebase not setup yet
        return 'Firebase Not Configured Correctly';
    }
    
    /**
     * Cleanup
     *
     * If your task takes longer than 15 minutes to run, this method
     * will be called before execute(). Use it to clean up anything which
     * may not have been done
     *
     * @return void
     */
    public function cleanup()
    {
    }
}
