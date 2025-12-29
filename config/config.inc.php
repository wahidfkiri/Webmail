<?php

$config = [];

// ==================== DATABASE CONFIGURATION ====================
$config['db_dsnw'] = 'mysql://root:@localhost/roundcube';

// ==================== IMAP CONFIGURATION ====================
$config['default_host'] = 'ssl://mailbox.nextstep-it.com';
$config['default_port'] = 993;
$config['imap_conn_options'] = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true,
    ],
];

// ==================== SMTP CONFIGURATION ====================
$config['smtp_server'] = 'ssl://smtp.nextstep-it.com';
$config['smtp_port'] = 465;
$config['smtp_user'] = '%u';
$config['smtp_pass'] = '%p';
$config['smtp_conn_options'] = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true,
    ],
];

// ==================== AUTHENTICATION & SECURITY ====================
$config['des_key'] = 'nS7!kL9@qY3#zR5$tV2%wX8&mP4*jH6^bC';
$config['enable_external_auth'] = true;
$config['session_auth'] = true;
$config['ip_check'] = false;
$config['useragent_check'] = false;
$config['enable_csrf_protection'] = false;

// ==================== SESSION ====================
$config['session_storage'] = 'db';
$config['db_session_table'] = 'session';
$config['session_lifetime'] = 0;
$config['session_timeout'] = 0;
$config['session_name'] = 'roundcube_sess';
$config['session_cookie_samesite'] = 'None';

// ==================== COOKIES ====================
$config['cookie_domain'] = '';
$config['cookie_path'] = '/';
$config['cookie_secure'] = false;
$config['cookie_samesite'] = 'Lax';
$config['cookie_httponly'] = true;

// ==================== SECURITY HEADERS ====================
$config['x_frame_options'] = '';
$config['content_security_policy'] = "default-src 'self' 'unsafe-inline' 'unsafe-eval'; img-src 'self' data: http: https;";

// ==================== AUTO-LOGIN CONFIGURATION ====================
$config['auto_create_user'] = true;
$config['auto_login'] = true;
$config['enable_auth_remote'] = true;
$config['remote_user_key'] = 'REMOTE_USER';


// ==================== GENERAL SETTINGS ====================
$config['product_name'] = 'Turki Avocats Webmail';
$config['skin'] = 'elastic';
$config['plugins'] = ['archive','zipdownload','password','autologin'];
$config['enable_installer'] = false;

// ==================== LANGUAGE & TIME ====================
$config['language'] = 'fr_FR';
$config['timezone'] = 'Europe/Paris';
$config['date_format'] = 'd/m/Y';
$config['time_format'] = 'H:i';

// ==================== MAIL SETTINGS ====================
$config['create_default_folders'] = true;
$config['default_imap_folders'] = ['INBOX','Drafts','Sent','Junk','Trash'];
$config['drafts_mbox'] = 'Drafts';
$config['junk_mbox'] = 'Junk';
$config['sent_mbox'] = 'Sent';
$config['trash_mbox'] = 'Trash';

// ==================== INTERFACE SETTINGS ====================
$config['preview_pane'] = true;
$config['check_all_folders'] = true;

// ==================== LOGGING ====================
$config['debug_level'] = 1;
$config['log_driver'] = 'file';
$config['log_dir'] = 'logs/';
$config['log_date_format'] = 'Y-m-d H:i:s';

// ==================== REMOVE SECURITY HEADERS FOR IFRAME ====================
function removeSecurityHeaders() {
    $headers = headers_list();
    foreach ($headers as $header) {
        if (stripos($header, 'X-Frame-Options') === 0 || stripos($header, 'Content-Security-Policy') === 0) {
            header_remove($header);
        }
    }
    header('X-Frame-Options: ALLOW-FROM http://localhost');
    header('Access-Control-Allow-Origin: http://localhost');
    header('Access-Control-Allow-Credentials: true');
}
if (php_sapi_name() !== 'cli') { removeSecurityHeaders(); }

$config['login_callback'] = function() {
    if(isset($_GET['_autologin']) && $_GET['_autologin'] == '1') {
        $_SERVER['REMOTE_USER'] = $_GET['_email'] ?? '';
        $_SERVER['REMOTE_PASS'] = '6NsNs23Nu'; // mot de passe réel
        $_SESSION['username'] = $_SERVER['REMOTE_USER'];
        $_SESSION['auth'] = true;

        return $_SERVER['REMOTE_USER'];
    }
    return null;
};





// ==================== ERROR HANDLING ====================
$config['display_version'] = false;
$config['devel_mode'] = false;
$config['session_error'] = function($message) {
    error_log("Roundcube session error: $message");
    return $message;
};

// ==================== END CONFIGURATION ====================
?>
