<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		echo GWF_Box::box(crypto_sub1_ciphertext($chall, WCChallenge::$cryptoSolution));
	},
));

function crypto_sub1_ciphertext(WC_Challenge $chall, $solution)
{
	WC_CryptoChall::checkPlaintext(strtolower($chall->trans('plaintext')), true, true);

	$chars1 = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
	$chars2 = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');
	shuffle($chars1);
	shuffle($chars2);

	$map = array();
	for ($i = 0; $i < 26; $i++) {
		$map[$chars1[$i]] = $chars2[$i];
	}

	$pt = $chall->trans('plaintext', array('solution' => $solution));
	$pt = strtoupper($pt);
	$pt = preg_replace('/[^A-Z ]/', '', $pt);

	$ct = crypto_sub1_encrypt($pt, $map);
	return $ct;
}

function crypto_sub1_encrypt($pt, array $map)
{
	$ct = '';
	$len = strlen($pt);
	for ($i = 0; $i < $len; $i++) {
		$c = $pt[$i];
		if ($c === ' ') {
			$ct .= ' ';
		} else {
			$ct .= $map[$c];
		}
	}
	return $ct;
}
