<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		include __DIR__ . '/login.php';
	},
));
