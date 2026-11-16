<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	require_once __DIR__ . '/secrets.php';
	require_once __DIR__ . '/code.include';
	noesc_createTable();
});
