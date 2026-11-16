<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	if (!class_exists('ChallengeTable')) {
		throw new RuntimeException('Sidology ChallengeTable is not available');
	}
	htmlDisplayError(ChallengeTable::addChallenge('Sidology', false, 5, 'challenge/sidology/index.php', 'Gizmore'));
	return array('skip_install' => true);
});
?>
