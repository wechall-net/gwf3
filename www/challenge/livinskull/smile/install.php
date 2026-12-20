<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/LIVIN_Smile.php';
	if (false === GDO::table('LIVIN_Smile')->createTable(true)) {
		die('Oops 0815!');
	}
});
