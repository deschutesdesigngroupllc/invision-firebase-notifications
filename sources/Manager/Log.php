<?php

namespace IPS\firebase\Manager;

use Kreait\Firebase\Messaging\CloudMessage;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

class _Log extends \IPS\Node\Model implements \IPS\Node\Permissions
{
    /**
     * [ActiveRecord] Multiton Store
     *
     * @var string
     */
    protected static $multitons;

    /**
     * [ActiveRecord] Database Table
     *
     * @var string
     */
    public static $databaseTable = 'firebase_logs';

    /**
     * [ActiveRecord] Database Prefix
     *
     * @var string
     */
    public static $databaseColumnId = 'id';

    /**
     * [Node] Order Database Column
     *
     * @var string
     */
    public static $databaseColumnOrder = 'date';

    /**
     * [Node] Node Title
     *
     * @var string
     */
    public static $nodeTitle = 'Logs';

    /**
     * [Node] Node Modal View
     *
     * @var bool
     */
    public static $modalForms = false;

    /**
     * [Node] Node ACP Restrictions
     *
     * @var array
     */
    protected static $restrictions = array(
        'app' => 'firebase',
        'module' => 'settings',
        'prefix' => 'logs_'
    );

    /**
     * [Node] Node Permission Language Prefix
     *
     * @var string
     */
    public static $permissionLangPrefix = 'perm_log_';

    /**
     * [Node] Node Permission App
     *
     * @var string
     */
    public static $permApp = 'firebase';

    /**
     * [Node] Node Permission Type
     *
     * @var string
     */
    public static $permType = 'log';

    /**
     * [Node] Node Permission Map
     *
     * @var array
     */
    public static $permissionMap = array(
        'view' => 'view',
    );

    /**
     * Whether a notification was successfully sent or not
     */
    const FIREBASE_RESPONSE_ERROR = 0;
    const FIREBASE_RESPONSE_SUCCESS = 1;

    /**
     * Log a notification
     *
     * @param CloudMessage $message
     *
     * @return |null
     */
    public static function log(CloudMessage $cloudMessage, $recipient = null, $response = array(), $status = self::FIREBASE_RESPONSE_SUCCESS)
    {
        // Anything to log?
        if (!$cloudMessage) {
            // Return nothing
            return null;
        }

        // Json encode our message
        $message = json_decode(json_encode($cloudMessage), true);

        // Create our new log
        $log = new static;
        $log->date = time();
        $log->notification = json_encode($message['notification']);
        $log->message = json_encode($cloudMessage);
        $log->recipient = $recipient;
        $log->response = json_encode($response);
        $log->status = $status;
        $log->save();
    }

    /**
     * Prune logs
     *
     * @param  int $days Older than (days) to prune
     * @return void
     */
    public static function pruneLogs($days)
    {
        // Select from the database where date is greater than
        \IPS\Db::i()->delete(static::$databaseTable, array( 'date<?', \IPS\DateTime::create()->sub(new \DateInterval('P' . $days . 'D'))->getTimestamp() ));
    }
}
