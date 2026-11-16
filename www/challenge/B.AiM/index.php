<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'baim_email' => function() {
		$user = GWF_User::getByName('BAIM');
		return false === $user ? 'baim{at}wechall{dot}net' : html_entity_decode($user->displayEMail(), ENT_QUOTES, 'UTF-8');
	},
	'gizmore_email' => function() {
		$user = GWF_User::getByName('gizmore');
		return false === $user ? 'gizmore{at}wechall{dot}net' : html_entity_decode($user->displayEMail(), ENT_QUOTES, 'UTF-8');
	},
	'solve_form_content_html' => function(WC_Challenge $chall, $placeholders) {
		require_once 'challenge/B.AiM/baim_solve_form.php';
		return WC_BaimForms::hasPermission()
			? $chall->trans('info_unlock', array('unlock' => $placeholders['unlock']))
			: '';
	},
), array(
));
