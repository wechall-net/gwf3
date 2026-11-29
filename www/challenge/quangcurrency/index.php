<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/qcy.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		echo qcy_navigation($chall);
	},
));
