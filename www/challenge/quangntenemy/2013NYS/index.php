<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
if (nys_first_stage_solved()) {
	header('Location: ' . NYS_STAGE_TWO_URL);
	die(0);
}
$key1 = nys_first_key();
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) use ($key1) {
		if (!$bot = GWF_User::getByName('Rudolph2013')) {
			die('oops');
		}
		if (!$user = GWF_User::getStaticOrGuest()) {
			die('oops');
		}

		if (Common::getGetString('letterbox') === 'santa.php') {
			if ('' === ($rec = $user->getValidMail())) {
				echo GWF_HTML::error('Happy Holidays', $chall->trans('err_no_mail'), false);
			} else {
				$mail = new GWF_Mail();
				$mail->setSender($bot->getValidMail());
				$mail->setSenderName('Rudolph Northwood');
				$mail->setReceiver($user->getValidMail());
				$mail->setReceiverName($user->getVar('user_name'));
				$mail->setupGPG($bot);
				$mail->setSubject($chall->transText('p1_subj'));
				$mail->setBody($chall->trans('p1_body'));
				$mail->addAttachment('0xdeadbeef.asc', $key1, 'application/octet-stream', false);
				$mail->sendAsText();
				echo GWF_HTML::message('Happy Holidays', $chall->trans('msg_mail_sent', array('email' => $user->getValidMail())), false);
			}
		}
	},
));
