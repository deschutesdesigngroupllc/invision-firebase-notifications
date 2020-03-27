<?php
/**
 * @brief		Firebase Notifications Application Class
 * @author		<a href='https://www.deschutesdesigngroup.com'>Deschutes Design Group LLC</a>
 * @copyright	(c) 2020 Deschutes Design Group LLC
 * @package		Invision Community
 * @subpackage	Firebase Notifications
 * @since		15 Mar 2020
 * @version		
 */
 
namespace IPS\firebase;

require_once \IPS\ROOT_PATH . '/applications/firebase/interface/vendor/autoload.php';

/**
 * Firebase Notifications Application Class
 */
class _Application extends \IPS\Application
{
	/**
	 * [Node] Get Icon for tree
	 *
	 * @note    Return the class for the icon (e.g. 'globe')
	 * @return    string|null
	 */
	protected function get__icon()
	{
		// Return the application icon
		return 'google';
	}
}