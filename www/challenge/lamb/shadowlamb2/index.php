<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
), array(
	'check' => function($answer, $chall) {
		require_once dirname(__DIR__) . '/shadowlamb1/WC5Lamb_Solution.php';
		if (!GWF_Session::isLoggedIn()) {
			echo GWF_HTML::error('Shadowlamb', 'Better login first!');
		} elseif (1 === ($code = WC5Lamb_Solution::validateSolution2($answer, GWF_Session::getUserID()))) {
			echo GWF_HTML::message('Shadowlamb', $chall->trans('msg_right'));
			return true;
		} else {
			echo GWF_HTML::error('Shadowlamb', $chall->trans('err_wrong_' . $code));
		}
	},
));
