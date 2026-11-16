<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'encoded_message_html' => function(WC_Challenge $chall) {
		static $encodedMessage = null;
		if ($encodedMessage !== null) {
			return $encodedMessage;
		}
		$url = 'challenge/training/encodings/url/saw_lotion.php?p=' . rawurlencode(WCChallenge::$cryptoSolution) . '&cid=52#password=fibre_optics';
		// Encode the translated plaintext, including the URL, byte for byte.
		$msg = $chall->trans('message', array('url' => $url));
		$encodedMessage = '';
		for ($i = 0; $i < strlen($msg); $i++) {
			$encodedMessage .= sprintf('%%%02X', ord($msg[$i]));
		}
		return '<pre style="white-space: pre-wrap; overflow-wrap: anywhere;">' . $encodedMessage . '</pre>';
	},
), array(
	'crypto_seed' => function($chall) {
		return require __DIR__ . '/secret.php';
	},
));
