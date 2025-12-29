<?php
/**
 * Roundcube Auto-login Plugin
 */

class autologin extends rcube_plugin
{
    public $task = 'login';
    
    function init()
    {
        $this->add_hook('authenticate', array($this, 'authenticate'));
        $this->add_hook('login_after', array($this, 'login_after'));
    }
    
    function authenticate($args)
    {
        $rcmail = rcmail::get_instance();
        
        // Check for auto-login token or parameter
        if (isset($_GET['autologin']) && $_GET['autologin'] == 'a1b2c3d4e5f67890123456789abcdef0123456789abcdef0123456789abcdef') {
            // Set credentials for auto-login
            $args['user'] = 'slim.turki@turkiavocats.com';
            $args['pass'] = 'QSD@rty08112017';
            $args['host'] = $rcmail->autoselect_host();
            $args['cookiecheck'] = false;
            $args['valid'] = true;
            
            // Log this attempt
            rcube::write_log('autologin', sprintf('Auto-login attempt for %s from %s', 
                $args['user'], $_SERVER['REMOTE_ADDR']));
        }
        
        return $args;
    }
    
    function login_after($args)
    {
        // Redirect to mailbox after successful login
        $rcmail = rcmail::get_instance();
        $rcmail->redirect(['_task' => 'mail']);
        exit;
    }
}