<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

WCChallenge::run(__DIR__, array(
), array(
	'check' => function($answer) {
		if ($answer === null) {
			return null;
		}
		return md5(preg_replace('/[^a-z]/', '', strtolower($answer)));
	},
));
