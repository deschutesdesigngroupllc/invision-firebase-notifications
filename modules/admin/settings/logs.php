<?php

namespace IPS\firebase\modules\admin\settings;

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    header(( isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0' ) . ' 403 Forbidden');
    exit;
}

/**
 * Logs
 */
class _logs extends \IPS\firebase\Dispatcher\Controller
{
    /**
     * @brief Has been CSRF-protected
     */
    public static $csrfProtected = true;

    /**
     * Execute
     *
     * @return void
     */
    public function execute()
    {
        // Check permissions
        \IPS\Dispatcher::i()->checkAcpPermission('logs_manage');

        // Call parent
        parent::execute();
    }

    /**
     * Display logs
     *
     * @return void
     */
    protected function manage()
    {
        // Create the table
        $table = new \IPS\Helpers\Table\Db(\IPS\firebase\Manager\Log::$databaseTable, \IPS\Http\Url::internal('app=firebase&module=settings&controller=logs'));
        $table->langPrefix = 'log_';
        $table->include = array( 'date', 'status', 'notification', 'recipient', 'response' );
        $table->sortBy = $table->sortBy ?: 'date';
        $table->sortDirection = $table->sortDirection ?: 'desc';
        $table->quickSearch = array( array( 'recipient' ), 'recipient' );
        $table->rowClasses = array( 'notification' => array( 'ipsTable_wrap' ), 'response' => array( 'ipsTable_wrap' ) );

        // Table parsers
        $table->parsers = array(
            'status' => function ($val) {
                // Return the status
                return \IPS\Theme::i()->getTemplate('notifications', 'firebase', 'admin')->status($val);
            },
            'notification' => function ($val) {
                // Return the date
                return json_decode($val, true)['body'];
            },
            'date' => function ($val) {
                // Return the date
                return \IPS\DateTime::ts($val);
            },
            'recipient' => function ($val) {
                // Return the recipient
                return sprintf("%s...", mb_substr($val, 0, 30));
            }
        );

        // Row Buttons
        $table->rowButtons = function ($row) {
            return array(
                'view'      => array(
                    'title' => 'view',
                    'icon'  => 'search',
                    'link'  => \IPS\Http\Url::internal('app=firebase&module=settings&controller=logs&do=view')->setQueryString('id', $row['id'])
                ),
                'delete'    => array(
                    'title' => 'delete',
                    'icon'  => 'times-circle',
                    'link'  => \IPS\Http\Url::internal('app=firebase&module=settings&controller=logs&do=delete')->setQueryString('id', $row['id']),
                    'data'  => array( 'delete' => '' )
                )
            );
        };

        // Add prune settings
        if (\IPS\Member::loggedIn()->hasAcpRestriction('firebase', 'logs', 'logs_prune_settings')) {
            // Add prune button
            \IPS\Output::i()->sidebar['actions'] = array(
                'settings'  => array(
                    'title'     => 'firebase_log_prune_settings',
                    'icon'      => 'cog',
                    'link'      => \IPS\Http\Url::internal('app=firebase&module=settings&controller=logs&do=pruneSettings'),
                    'data'      => array( 'ipsDialog' => '', 'ipsDialog-title' => \IPS\Member::loggedIn()->language()->addToStack('firebase_log_prune_settings') )
                )
            );
        }

        // Output it
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_logs');
        \IPS\Output::i()->output = $table;
    }

    /**
     * View a log
     *
     * @return void
     */
    protected function view()
    {
        // Try and load the log
        try {
            // Load the log
            $log = \IPS\firebase\Manager\Log::load(\IPS\Request::i()->id);
        }

        // Unable to load the log
        catch (\OutOfRangeException $e) {
            // Return an error
            \IPS\Output::i()->error('node_error', '2C324/1', 404, '');
        }

        // Add delete button
        \IPS\Output::i()->sidebar['actions']['delete'] = array(
            'icon'  => 'times-circle',
            'link'  => \IPS\Http\Url::internal('app=firebase&module=settings&controller=logs&do=delete')->setQueryString('id', $log->id),
            'title' => 'delete',
            'data'  => array( 'confirm' => '' )
        );

        // Display the log
        \IPS\Output::i()->title  = \IPS\Member::loggedIn()->language()->addToStack('firebase_log');
        \IPS\Output::i()->breadcrumb[] = array( \IPS\Http\Url::internal("app=firebase&module=settings&controller=logs"), \IPS\Member::loggedIn()->language()->addToStack('firebase_logs') );
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('logs', 'firebase', 'admin')->log($log);
    }


    /**
     * Delete a log
     *
     * @return void
     */
    protected function delete()
    {
        // Try and load the log
        try {
            // Load the log
            $log = \IPS\firebase\Manager\Log::load(\IPS\Request::i()->id);
        }

        // Unable to load the log
        catch (\OutOfRangeException $e) {
            // Return error
            \IPS\Output::i()->error('node_error', '2C324/2', 404, '');
        }

        // Make sure we confirmed deletion
        \IPS\Request::i()->confirmedDelete();

        // Delete the log
        $log->delete();

        // Redirect
        \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=firebase&module=settings&controller=logs'), 'deleted');
    }

    /**
     * Prune Settings
     *
     * @return void
     */
    protected function pruneSettings()
    {
        // Check permissions
        \IPS\Dispatcher::i()->checkAcpPermission('logs_prune_settings');

        // Create our form
        $form = new \IPS\Helpers\Form;
        $form->add(new \IPS\Helpers\Form\Number('firebase_log_prune_settings', \IPS\Settings::i()->firebase_log_prune_settings, false, array( 'unlimited' => 0, 'unlimitedLang' => 'never' ), null, \IPS\Member::loggedIn()->language()->addToStack('after'), \IPS\Member::loggedIn()->language()->addToStack('days'), 'prune_log_moderator'));

        // If we have values
        if ($values = $form->values()) {
            // Save the form settings
            $form->saveAsSettings();

            // Redirect back to logs
            \IPS\Output::i()->redirect(\IPS\Http\Url::internal('app=firebase&module=settings&controller=logs'), 'saved');
        }

        // Set title and output
        \IPS\Output::i()->title = \IPS\Member::loggedIn()->language()->addToStack('firebase_log_prune_settings');
        \IPS\Output::i()->output = \IPS\Theme::i()->getTemplate('global', 'core', 'admin')->block('firebase_log_prune_settings', $form, false);
    }
}
