<?php
require_once dirname(__DIR__, 4) . '/challenge/WCChallenge.php';
WCChallenge::run(dirname(__DIR__), array(), array(
	'request' => function() {
		return array('solved' => true);
	},
));
