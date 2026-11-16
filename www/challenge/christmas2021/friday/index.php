<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/form.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		$form = new Black_Friday_Form();
		$accepted = WCChallenge::$definition['placeholders']['response_status'];
		if ($form->execute($answer, $accepted)) {
			return true;
		}
		echo GWF_HTML::error('Friday', $chall->trans('err_friday'));
		return null;
	},
));
