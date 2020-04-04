//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if ( !\defined( '\IPS\SUITE_UNIQUE_KEY' ) )
{
	exit;
}

class firebase_hook_notification extends _HOOK_CLASS_
{
	/**
	 * Build Matrix
	 *
	 * @param \IPS\Member $member The member
	 *
	 * @return    \IPS\Helpers\Form\Matrix
	 */
	static public function buildMatrix( \IPS\Member $member )
	{
		// Get parent matrix
		$matrix = parent::buildMatrix( $member );

		// Get our notification preference data
		$preferences = iterator_to_array( \IPS\Db::i()->select( '*', 'firebase_notification_preferences', array( 'member_id=?', $member->member_id ) )->setKeyField( 'notification_key' )->setValueField( 'preference' ) );

		// Insert new firebase column into the notification matrix
		$matrix->columns[ 'member_notifications_firebase' ] = function ( $key, $value, $data ) use ( $preferences )
		{
			// Get key name
			$column = trim( preg_replace('/[\[{\(].*[\]}\)]/U' , '', $key ) );

			// Return the yes no form checkbox
			return new \IPS\Helpers\Form\YesNo( $key, $preferences[ $column ], FALSE );
		};

		// Return the matrix
		return $matrix;
	}

	/**
	 * Save Matrix
	 *
	 * @param \IPS\Member $member The member
	 * @param array $values       Values from matrix
	 *
	 * @return    void
	 */
	static public function saveMatrix( \IPS\Member $member, $values )
	{
		// Remove our current notification preferences
		\IPS\Db::i()->delete( 'firebase_notification_preferences', array( 'member_id=?', $member->member_id ) );

		// Create our insert array
		$insert = array();

		// Loop over the notifications
		foreach ( $values['notifications'] as $key => $value )
		{
			// If the user selected firebase
			if ( $value['member_notifications_firebase'] )
			{
				// Add the preference to the insert array
				$insert[] = array(
					'member_id'			=> $member->member_id,
					'notification_key'	=> $key,
					'preference'		=> $value['member_notifications_firebase']
				);
			}
		}

		// Insert the preference
		\IPS\Db::i()->insert( 'firebase_notification_preferences', $insert );

		// Perform the native save for inline and email, which deletes the current settings
		return parent::saveMatrix( $member, $values );
	}

	/**
	 * Send Notification
	 *
	 * Override and send firebase notifications before finishing and
	 * sending internal notifications.
	 *
	 * @param	array	$sentTo		Members who have already received a notification and how (same format as the return value) to prevent duplicates
	 * @return	array	The members that were notified and how they were notified
	 */
	public function send( $sentTo=array() )
	{
		// Send the notification first so everything is done DB wise
		$result = parent::send( $sentTo );

		// If the application is enabled
		if ( \IPS\Application::load( 'firebase' )->enabled )
		{
			// Try and send a notification
			try
			{
				// Send the firebase notifications as well
				\IPS\firebase\Notification\Firebase::createFromNotification( $this )->send();
			}

			// Catch any errors
			catch ( Exception $exception ) {}
		}

		// Return the result
		return $result;
	}
}
