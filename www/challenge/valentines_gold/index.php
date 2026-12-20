<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'tehron' => function() {
		$user = GWF_User::getStaticOrGuest();
		return $user->isGuest() ? 'tehron' : $user->getVar('user_name');
	},
));
