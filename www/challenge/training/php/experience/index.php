<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		$data = require __DIR__ . '/data.php';
		$solution = require __DIR__ . '/solution.php';
		require_once __DIR__ . '/secrets.php';
		if (!($db = gdo_db_instance(EXP_DB_HOST, EXP_DB_USER, EXP_DB_PASS, EXP_DB_NAME))) {
			echo GWF_HTML::err('ERR_DATABASE', array(__FILE__, __LINE__));
		} else {
			require __DIR__ . '/blackbox.php';
		}
	},
));
