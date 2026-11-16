<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';

function wccgpg_doit(WC_Challenge $chall, $user) {
	if ($user === false) {
		echo GWF_HTML::error('GPG', $chall->trans('err_login'), false);
		return;
	}
	if (!$user->hasValidMail()) {
		echo GWF_HTML::error('GPG', $chall->trans('err_no_mail'));
		return;
	}
	$receiver = $user->getValidMail();
	if (!function_exists('gnupg_init')) {
		echo GWF_HTML::error('GPG', $chall->trans('err_server'));
		return;
	}
	if (false === GWF_PublicKey::getFingerprintForUser($user)) {
		echo GWF_HTML::error('GPG', $chall->trans('err_no_gpg', array('url' => GWF_WEB_ROOT . 'account')), false);
		return;
	}
	$solution = WCChallenge::$cryptoSolution;
	$mail = new GWF_Mail();
	$mail->setSubject($chall->transText('mail_s'));
	$mail->setSender(GWF_BOT_EMAIL);
	$mail->setReceiver($receiver);
	$mail->setBody($chall->trans('mail_b', array('username' => $user->getVar('user_name'), 'solution' => $solution)));
	if (false === $mail->sendToUser($user)) {
		echo GWF_HTML::err('ERR_MAIL_SENT');
	} else {
		echo GWF_HTML::message('GPG', $chall->trans('msg_mail_sent', array('email' => $receiver)));
	}
};
WCChallenge::run(__DIR__, array(), array(
	'crypto_seed' => function($chall) {
		return require __DIR__ . '/secret.php';
	},
	'request' => function($chall, $answer) {
		if (!isset($_POST['send'])) {
			return null;
		}
		wccgpg_doit($chall, GWF_Session::getUser());
		return array('handled' => true);
	},
));
