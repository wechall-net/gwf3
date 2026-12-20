<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
$plaintext = require __DIR__ . '/secred.php';
$chall = WCChallenge::load(__DIR__);
if ($chall === false) {
	return;
}
if ((string)$chall->getID() === '0') {
	$chall->setSolution(get_rect_or_die_trying($plaintext));
}
WCChallenge::run(__DIR__, array(), array(
	'transmission' => function() use ($plaintext) {
		$compatible = compatible($plaintext);
		$encoded = morse_encode($compatible);
		$evil = make_it_pure_evil($encoded);
		return sprintf('<code style="word-wrap: break-word!important; white-space: break-spaces!important; width: 42%%!important; display: block!important; margin: 37px!important;">%s</code>', $evil);
	},
));
