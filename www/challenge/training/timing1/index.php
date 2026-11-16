<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
), array(
	'check' => function($answer, $chall) {
		if (!isset($_POST['solve'])) {
			return null;
		}
		return require __DIR__ . '/vulnerable.php';
	},
));
