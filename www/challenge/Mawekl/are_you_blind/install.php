<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/settings.php';
	require_once __DIR__ . '/vuln.php';
	if (false === blightInstall()) {
		die('DB ERROR!');
	}
});
