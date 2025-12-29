<?php
class auto_login extends rcube_plugin
{
    public $task = 'login';

    function init()
    {
        $this->add_hook('startup', [$this, 'check_sso']);
    }

    function check_sso($args)
    {
        $user = rcube_utils::get_input_value('user', rcube_utils::INPUT_GET);
        if ($user) {
            // Utiliser email + mot de passe statique pour test
            $imap_user = $user;
            $imap_pass = '6NsNs23Nu'; // mot de passe réel

            // Forcer l’authentification Roundcube
            $_SERVER['REMOTE_USER'] = $imap_user;
            $_SERVER['REMOTE_PASS'] = $imap_pass;

            $args['action'] = 'login';
            $args['user'] = $imap_user;
            $args['pass'] = $imap_pass;
        }

        return $args;
    }
}
