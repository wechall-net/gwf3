<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';

if (blackhat_has_key()) {
	define('NO_HEADER_PLEASE', true);
}

$chall = WCChallenge::load(__DIR__);
if ($chall === false) {
	return;
}
if (blackhat_has_key()) {
	GWF_Website::redirect(GWF_WEB_ROOT . BLACKHAT_LOGIN_URL);
	die();
}

WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		if (Common::getGet('key') !== false) {
			echo GWF_HTML::error('Black Hat Tale', $chall->trans('bad'));
		}
		return array('handled' => true);
	},
));
