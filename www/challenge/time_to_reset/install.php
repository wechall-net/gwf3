<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/TTR_Tokens.include';
	if (!GDO::table('TTR_Tokens')->createTable(true)) {
		die('ERROR in Table install.');
	}
});
