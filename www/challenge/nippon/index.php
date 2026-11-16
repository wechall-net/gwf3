<?php
$signs = require __DIR__ . '/signs.php';
require_once dirname(__DIR__) . '/WCChallenge.php';
$chall = WCChallenge::load(__DIR__);
if ($chall === false) {
	return;
}
WCChallenge::run(__DIR__, array(
	'signs_html' => $signs,
), array(
	'before_check' => function($answer) {
		for ($i = 0; $i < 3; $i++) {
			$answer = sha1($answer);
		}
		return $answer;
	},
));
