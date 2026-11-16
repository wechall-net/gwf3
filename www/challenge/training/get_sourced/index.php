<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'after_footer' => function($chall, $placeholders) {
		$solution = $chall->trans('solution', array('password' => TRAIN_GET_SOURCED_PASSWORD));
		return '<!-- ' . $chall->trans('comment') . ' -->' .
			str_repeat(PHP_EOL, 37) .
			str_repeat(str_repeat(' ', 74) . PHP_EOL, 48) .
			str_repeat(' ', 247) . '<!-- ' . $solution . ' -->' . str_repeat(' ', 247) . PHP_EOL;
	},
));
