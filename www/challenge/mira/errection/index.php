<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'message_html' => function() {
		static $message = null;
		if ($message !== null) {
			return $message;
		}
		require_once __DIR__ . '/secred.php';
		$text = require __DIR__ . '/secret.php';
		$message = sprintf('<code style="width: 23.42%%">%s</code>', $text);
		return $message;
	},
));
