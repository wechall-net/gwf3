<?php
require_once dirname(__DIR__) . '/WCChallenge.php';

function ttr2_submit(WC_Challenge $chall, $answer)
{
	if (!is_string($answer) || $answer === '') {
		return;
	}
	$sessid = GWF_Session::getSessSID();

	# First check all "custom" solutions
	$solutions = TTR2_Tokens::getSolutions($sessid);
	foreach ($solutions as $solution) {
		if ($solution['ttr_token'] === $answer) {
			echo GWF_HTML::message($chall->trans('title'), $chall->trans('msg_reset_own', array('solution' => $solution['ttr_email'])));
			return;
		}
	}

	# Now lets check "THE" solution
	$solution = TTR2_Tokens::getSolution($sessid);
	$chall->setSolution($solution['ttr_token']);
	$chall->onSolve(GWF_User::getStaticOrGuest(), $answer);
}

WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall, $answer) {
		require_once __DIR__ . '/TTR2_Form.include';
		require_once __DIR__ . '/TTR2_Tokens.include';
		if (isset($_POST['solve'])) {
			ttr2_submit($chall, $answer);
		}
		echo GWF_Website::getDefaultOutput();
		return array('handled' => true);
	},
));
