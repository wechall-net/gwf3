<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'encoded_message' => function(WC_Challenge $chall, $placeholders) {
		$msg = $chall->trans('message', array('solution' => $placeholders['crypto_solution']));
		$values = array();
		for ($i = 0; $i < strlen($msg); $i++) {
			$values[] = ord($msg[$i]);
		}
		return implode(', ', $values);
	},
));
