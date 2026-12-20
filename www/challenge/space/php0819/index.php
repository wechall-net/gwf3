<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall, $answer) {
		if (!isset($_GET['eval']) && $answer === null) {
			return null;
		}
		$answer = isset($_GET['eval']) ? $_GET['eval'] : $answer;
		GWF_Debug::setDieOnError(false);
		GWF_Debug::setMailOnError(false);
		require_once __DIR__ . '/php0819.php';
		$solved = $challenge($answer);
		GWF_Debug::setDieOnError(true);
		GWF_Debug::setMailOnError(true);
		return $solved ? true : array('handled' => true);
	},
));
