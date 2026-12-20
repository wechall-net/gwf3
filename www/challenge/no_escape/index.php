<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		require_once __DIR__ . '/code.include';
		if ($who = Common::getGetString('vote_for', false)) {
			noesc_voteup($who);
		}
		echo noesc_DisplayVotes($chall);
	},
));
