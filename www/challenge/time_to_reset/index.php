<?php
require_once dirname(__DIR__) . '/WCChallenge.php';

function ttr_random($len, $alpha='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789')
{
	$alphalen = strlen($alpha) - 1;
	$key = '';
	for ($i = 0; $i < $len; $i++) {
		$key .= $alpha[rand(0, $alphalen)];
	}
	return $key;
}

function ttr_request(WC_Challenge $chall, GWF_Form $form)
{
	if (false !== ($errors = $form->validate($chall))) {
		return $errors;
	}

	# Generate reset token
	$sid = GWF_Session::getSessSID();
	$email = $form->getVar('email');
	$token = ttr_random(16);
	if (!TTR_Tokens::insertToken($sid, $email, $token)) {
		return GWF_HTML::err('ERR_DATABASE', array(__FILE__, __LINE__));
	}

	# If it's your own real mail, even send it for the lulz :)
	if ($email === GWF_User::getStaticOrGuest()->getValidMail()) {
		ttr_mail_me($chall, $email, $token);
	}
	return GWF_HTML::message($chall->trans('title'), $chall->trans('msg_mail_sent'));
}

function ttr_submit(WC_Challenge $chall, $answer)
{
	if (!is_string($answer) || $answer === '') {
		return;
	}
	$sessid = GWF_Session::getSessSID();

	# First check all "custom" solutions
	$solutions = TTR_Tokens::getSolutions($sessid);
	foreach ($solutions as $solution) {
		if ($solution['ttr_token'] === $answer) {
			echo GWF_HTML::message($chall->trans('title'), $chall->trans('msg_reset_own', array('solution' => $solution['ttr_email'])));
			return;
		}
	}

	# Now lets check "THE" solution
	$solution = TTR_Tokens::getSolution($sessid);
	$chall->setSolution($solution['ttr_token']);
	$chall->onSolve(GWF_User::getStaticOrGuest(), $answer);
}

function ttr_mail_me(WC_Challenge $chall, $email, $token)
{
	$mail = new GWF_Mail();
	$mail->setSender(GWF_BOT_EMAIL);
	$mail->setReceiver($email);
	$mail->setSubject($chall->transText('mail_subj'));
	$mail->setBody($chall->trans('mail_body', array('password' => $token)));
	$mail->sendAsHTML('gizmore@wechall.net'); # cc me for testing purposes
}

$form = null;
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall, $answer) use (&$form) {
		require_once __DIR__ . '/TTR_Form.include';
		require_once __DIR__ . '/TTR_Tokens.include';

		# Generate csrf token
		srand(time() + rand(0, 100));
		$csrf = ttr_random(32);
		$ttr = new TTR_Form();
		$form = $ttr->getForm($chall, $csrf);
		if (isset($_POST['reset'])) {
			echo ttr_request($chall, $form);
		} elseif (isset($_POST['solve'])) {
			ttr_submit($chall, $answer);
		}
		echo GWF_Website::getDefaultOutput();
		return array('handled' => true);
	},
	'render' => function($chall) use (&$form) {
		echo $form->templateY($chall->trans('ft_reset'), GWF_WEB_ROOT . 'challenge/time_to_reset/index.php');
		srand(GWF_Random::rand()); # Reset seed to something more secure. (thx noother) (thx Mart)
	},
));
