<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		echo GWF_Box::box(crypto_dig1_ciphertext($chall, WCChallenge::$cryptoSolution));
	},
));

function crypto_dig1_ciphertext(WC_Challenge $chall, $solution)
{
	WC_CryptoChall::checkPlaintext($chall->trans('plaintext'), true);

	$pt = $chall->trans('plaintext', array('solution' => $solution));
	$ct = crypto_dig1_encrypt($pt);
	return $ct;
}

function crypto_dig1_encrypt($pt)
{
	$map = array();
	$ct = '';
	$len = strlen($pt);
	for ($i = 0; $i < $len; $i++) {
		$c = $pt[$i];
		if ($c === ' ') {
			$ct .= ' ';
		} else {
			if (!isset($map[$c])) {
				$map = crypto_dig1_map($map, $c);
			}
			$ct .= $map[$c];
		}
	}
	return $ct;
}

function crypto_dig1_map(array &$map, $c)
{
	while (true) {
		$m = GWF_Random::randomKey(2, 'abcdefghijklmnopqrstuvwxyz');
		if (!in_array($m, $map)) {
			$map[$c] = $m;
			break;
		}
	}
	return $map;
}
