<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		WC_CryptoChall::checkPlaintext($chall->trans('plaintext'), true);
		$pt = $chall->trans('plaintext', array('solution' => WCChallenge::$cryptoSolution));
		$ct = '';
		$key = rand(1, 127);
		for ($i = 0; $i < strlen($pt); $i++) {
			$ct .= $pt[$i] === ' ' ? ' ' : chr((ord($pt[$i]) + $key) % 128);
		}
		echo GWF_Box::box(WC_CryptoChall::hexdump($ct));
	},
));
