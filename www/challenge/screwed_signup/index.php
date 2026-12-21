<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'account_links_content_html' => function($chall, $placeholders) {
		$buttons = array(
			GWF_Button::generic($chall->trans('btn_register'), 'register.php'),
			GWF_Button::generic($chall->trans('btn_login'), 'login.php'),
		);
		return GWF_Button::wrap(implode(PHP_EOL, $buttons));
	},
));
