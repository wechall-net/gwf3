<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'crypto_seed' => function($chall) {
		return shadowlamb4_seed();
	},
));
