<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

WCChallenge::run(__DIR__, array(), array(
	'before_check' => function($answer) {
		return md5(preg_replace('/[^a-z]/', '', strtolower($answer)));
	},
));
