<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(
), array(
	'check' => function($answer, $chall) {
		return sidology_check($chall, $answer);
	},
));
