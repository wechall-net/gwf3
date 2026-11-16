<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		require_once __DIR__ . '/solution.php';
		what_is_your_name_check_solution($chall);
	},
));
