<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';

function crypto_caesar_1_ciphertext(WC_Challenge $chall)
{
	WC_CryptoChall::checkPlaintext(strtoupper($chall->trans('plaintext')));
	$plaintext = strtoupper($chall->trans('plaintext', array('solution' => WCChallenge::$cryptoSolution)));
	$plaintext = preg_replace('/[^A-Z ]/', '', $plaintext);
	$ciphertext = '';
	$key = rand(1, 25);
	for ($i = 0; $i < strlen($plaintext); $i++) {
		$ciphertext .= $plaintext[$i] === ' ' ? ' ' : chr(((ord($plaintext[$i]) - ord('A') + $key) % 26) + ord('A'));
	}
	return $ciphertext;
}

WCChallenge::run(__DIR__, array(
	'ciphertext_content_html' => function($chall) {
		return crypto_caesar_1_ciphertext($chall);
	},
));
