<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	return get_rect_or_die_trying(require __DIR__ . '/secred.php');
});
