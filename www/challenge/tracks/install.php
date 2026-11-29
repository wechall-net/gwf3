<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/MySession.php';
	require_once __DIR__ . '/MyVotes.php';
	if (false === GDO::table('MySession')->createTable(true)) {
		die('Oops1');
	}
	if (false === GDO::table('MyVotes')->createTable(true)) {
		die('Oops2');
	}
});
