<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	$solution = require __DIR__ . '/secret.php';
	return $solution[1];
});
