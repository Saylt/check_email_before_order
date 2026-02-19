<?php

use Tygh\Tygh;

if (!defined('BOOTSTRAP')) { die('Access denied'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}
if (!defined('AJAX_REQUEST')) {
    return;
}

if ($mode === 'check_email') {
    $params = $_REQUEST;
    if (empty($params['email'])) {
        return;
    }
    $auth = Tygh::$app['session']['auth'];
    if (!$auth['user_id'] && fn_is_user_exists(0, $params)) {
        /** @var \Tygh\Ajax $ajax */
        $ajax = Tygh::$app['ajax'];
        $ajax->assign('has_errors', true);
        $view = Tygh::$app['view'];
        $view->assign('email', $params['email']);

        fn_set_notification(
            'I',
            __('checkout.email_exists.popup.title'),
            $view->fetch('views/checkout/components/user_exists.tpl')
        );
        fn_delete_notification('error_checkout_user_exists');
    }
}
