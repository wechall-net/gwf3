<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
$secret = require __DIR__ . '/secret.php';
WCChallenge::run(__DIR__, array(
	'url' => function() use ($secret) {
		$sid = GWF_Session::getSessSID();
		return 'https://gidgud.wechall.net?sessid=' . rawurlencode($sid) . '&sessh=' . rawurlencode(md5($sid . $secret . $secret . $sid));
	},
), array(
	'request' => function($chall) {
		$sid = GWF_Session::getSessSID();
		if ($sid == 0) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_sessid'));
		}
		return null;
	},
	'solution' => function($chall) use ($secret) {
		$sid = GWF_Session::getSessSID();
		return md5($sid . $secret . $sid . $secret . $sid);
	},
));
