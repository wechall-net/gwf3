<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'current_port' => function() { return $_SERVER['REMOTE_PORT']; },
), array(
	'request' => function($chall) {
		if ($_SERVER['REMOTE_PORT'] == 42) {
			$chall->onChallengeSolved();
		}
		return array('handled' => true);
	},
));
