<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'count' => function() { return count(require __DIR__ . '/solution.php'); },
), array(
	'before_check' => function($answer) {
		return preg_replace('/[^a-z]/', '', strtolower($answer));
	},
));
