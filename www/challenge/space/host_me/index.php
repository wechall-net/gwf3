<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'request' => function() {
		require_once __DIR__ . '/host_me.php';
		if ($challenge()) {
			return array('solved' => true);
		}
		return null;
	},
));
