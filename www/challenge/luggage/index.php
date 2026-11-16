<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
require_once dirname(__DIR__, 2) . '/../core/module/WeChall/WC_CryptoChall.php';
function getQrDetails(WC_Challenge $chall)
{
	$qr_seed = WC_CryptoChall::generateSolution(LUGGAGE_QR_SEED, true, true, 4);
	$locker = (ord($qr_seed[0]) % 30) + 1;
	$row = (ord($qr_seed[1]) % 20) + 1;
	$date = (string)$chall->getID() === '0' ? 1716669785 : GWF_Time::getTimestamp($chall->getDate());
	$raw_time = $date - 3600 * 24 * 30 * (ord($qr_seed[2]) % 12) - ord($qr_seed[0]) * 60 + ord($qr_seed[1]);
	return array($locker, $row, $raw_time);
}

// Resolve request-local challenge data before WCChallenge::run() renders it.
$chall = WCChallenge::load(__DIR__);
if ($chall === false) {
	return;
}
$qrDetails = getQrDetails($chall);
WCChallenge::run(__DIR__, array(
	'time' => GWF_Time::displayTimestamp($qrDetails[2], false, false),
	'locker' => $qrDetails[0],
	'row' => $qrDetails[1],
), array(
	'request' => function($chall) {
		$sid = GWF_Session::getSessSID();
		if ($sid == 0) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_sessid'));
		}
		return null;
	},
	'solution' => function($chall) {
		$solution = require __DIR__ . '/secret.php';
		return array(
			'solution' => $solution($chall),
			'case_sensitive' => false,
			'success' => $chall->trans('sucess_msg'),
		);
	},
));
