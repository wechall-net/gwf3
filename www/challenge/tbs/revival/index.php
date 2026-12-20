<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

$coolPeople = require __DIR__ . '/secret_carrier_message.php';
require __DIR__ . '/lib.php';
function tbsRevivalContent(array $coolPeople)
{
	$message = get_tbs_message();
	list($encoded, $carrier) = tbs_encode($message, $coolPeople);
	return array(
		'message' => $message,
		'carrier' => $carrier,
		'encoded' => $encoded,
	);
}

WCChallenge::run(__DIR__, function($chall, $placeholders) use ($coolPeople) {
	return tbsRevivalContent($coolPeople);
}, array(
	'solution' => function($chall, $answer) use ($coolPeople) {
		if (check_tbs_solution($answer)) {
			return array('solved' => true);
		}
		return array('error' => $chall->trans('err_wrong', array('alerted_person' => GWF_Random::arrayItem($coolPeople))));
	},
));
