<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'solution' => function($chall, $answer) {
		$solver = require __DIR__ . '/packaging.php';
		if ($solver($chall, $answer)) {
			return true;
		}
		return array('error' => $chall->trans('err_wrong'));
	},
));
