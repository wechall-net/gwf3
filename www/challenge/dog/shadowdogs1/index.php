<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		require_once 'challenge/dog/shadowdogs/WC5Dog_Solution.php';
		if (!GWF_Session::isLoggedIn()) {
			echo GWF_HTML::error('Shadowdogs', 'Better login first!');
		} elseif (1 === ($code = WC5Dog_Solution::validateSolution4($answer))) {
			echo GWF_HTML::message('Shadowdogs', $chall->trans('msg_right'));
			return true;
		} else {
			echo GWF_HTML::error('Shadowdogs', $chall->trans('err_wrong_' . $code));
		}
	},
));
