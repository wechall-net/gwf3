<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/../shadowlamb1/WC5Lamb_Solution.php';
	if (false === GDO::table('WC5Lamb_Solution')->createTable(false)) {
		die('Oops 0815!');
	}
});
