<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'before_check' => function($answer) {
		$answer = strtolower($answer);
		for ($i = 0; $i < 5; $i++) {
			$answer = hash('sha384', $answer);
		}
		return $answer;
	},
));
