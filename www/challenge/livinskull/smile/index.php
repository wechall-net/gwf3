<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'solution' => function($chall, $answer, $user) {
		require_once 'challenge/livinskull/smile/LIVIN_Smile.php';
		return LIVIN_Smile::getSolution();
	},
));
