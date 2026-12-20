<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'n' => function() {
		$values = require __DIR__ . '/solution.php';
		return $values[0];
	},
));
