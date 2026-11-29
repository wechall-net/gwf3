<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'before_check' => function($answer) {
		return strtoupper(md5($answer));
	},
));
