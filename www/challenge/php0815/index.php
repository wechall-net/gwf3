<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		if (php0815Check($answer, $chall)) {
			htmlDisplayMessage($chall->trans('0815_solved'));
			return true;
		}
		htmlDisplayError('Wrong :(');
		return null;
	},
));
