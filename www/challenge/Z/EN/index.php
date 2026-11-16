<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/generator/zen.php';
WCChallenge::run(__DIR__, array(
	'numbers' => function() { return generate_zen_numbers(); },
));
