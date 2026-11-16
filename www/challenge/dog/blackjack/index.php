<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		require_once 'challenge/dog/shadowdogs1/WC5Dog_Solution.php';
		if (!GWF_Session::isLoggedIn()) {
			echo GWF_HTML::error('Blackjack', 'Better login first!');
		} else {
			switch (WC5Dog_Solution::validateSolutionBJ($answer)) {
				case 1:
					echo GWF_HTML::message('Blackjack', $chall->trans('msg_right'));
					return true;
				case -2: echo GWF_HTML::error('Blackjack', $chall->trans('err_token'));
					break;
				default: echo GWF_HTML::error('Blackjack', $chall->trans('err_wrong'));
					break;
			}
		}
	},
));
