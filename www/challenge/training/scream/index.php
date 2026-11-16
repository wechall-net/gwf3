<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
$secret = require __DIR__ . '/secret.php';
WCChallenge::run(__DIR__, array(
	'ciphertext' => function($chall) use ($secret) {
		$user = GWF_User::getStaticOrGuest();
		$username = $user->isGuest() ? 'hacker' : $user->displayUsername();
		srand(crc32($username));
		shuffle($secret['alphabet']);
		$ciphertext = encrypt(sprintf($secret['en'], $username, WCChallenge::$cryptoSolution), $secret['alphabet']);
		GWF_Session::set('scream_solution', WCChallenge::$cryptoSolution);
		GWF_Session::set('scream_ciphertext', $ciphertext);
		return $ciphertext;
	},
), array(
	'crypto_seed' => function($chall) {
		return SCREAM_SOLUTION_SEED;
	},
));
