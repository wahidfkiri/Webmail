<?php

class laravel_sso extends rcube_plugin
{
    public $task = 'login';

    function init()
    {
        $this->add_hook('startup', [$this, 'auto_sso']);
    }

    function auto_sso($args)
    {
        if (!empty($_GET['sso'])) {
            $token = $_GET['sso'];

            // ⚠️ EXEMPLE TEST (statique)
            // En prod → API Laravel ou Redis
            $user = 'slim.turki@turkiavocats.com';
            $pass = 'QSD@rty08112017';

            $rcmail = rcmail::get_instance();
            $host = $rcmail->autoselect_host();

            if ($rcmail->login($user, $pass, $host, true)) {

                // session OK
                $rcmail->session->remove('temp');
                $rcmail->session->regenerate_id(false);
                $rcmail->session->set_auth_cookie();
                $rcmail->log_login();

                header('Location: ' . $rcmail->url(['_task' => 'mail'], true));
                exit;
            }
        }

        return $args;
    }
}
