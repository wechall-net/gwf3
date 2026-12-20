<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		echo GWF_Box::box(crypto_sub2_ciphertext($chall, WCChallenge::$cryptoSolution));
	},
));

function crypto_sub2_ciphertext(WC_Challenge $chall, $solution)
{
	WC_CryptoChall::checkPlaintext($chall->trans('plaintext'), true);

	$chars1 = array();
	for ($i = 0; $i < 256; $i++) {
		$chars1[] = chr($i);
	}
	$chars2 = array();
	for ($i = 0; $i < 256; $i++) {
		$chars2[] = chr($i);
	}
	shuffle($chars1);
	shuffle($chars2);

	$map = array();
	for ($i = 0; $i < 256; $i++) {
		$map[$chars1[$i]] = $chars2[$i];
	}

	$pt = $chall->trans('plaintext', array('solution' => $solution));
	$ct = crypto_sub2_encrypt($pt, $map);
	return WC_CryptoChall::hexdump($ct);
}

function crypto_sub2_encrypt($pt, array $map)
{
	$ct = '';
	$len = strlen($pt);
	for ($i = 0; $i < $len; $i++) {
		$c = $pt[$i];
		// if ($c === ' ') {
		//     $ct .= ' ';
		// } else {
		$ct .= $map[$c];
		// }
	}
	return $ct;
}
