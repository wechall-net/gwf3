<?php
require_once dirname(__DIR__, 4) . '/WCChallenge.php';
WCChallenge::run(dirname(__DIR__), array(), array(
	'request' => function($chall) {
		return array('solved' => true);
	},
));
