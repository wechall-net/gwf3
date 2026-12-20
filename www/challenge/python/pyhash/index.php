<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall, $answer) {
		if ($answer === null) {
			return null;
		}
		$secret = require __DIR__ . '/secret.php';
		if ($answer == $secret[0]) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_too_easy'));
			return array('handled' => true);
		}
		return null;
	},
));
