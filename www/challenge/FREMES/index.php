<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		if (false === ($key = GWF_Session::get('FREMEN_KEY', false))) {
			echo GWF_HTML::error('Fremes', $chall->trans('err_try'));
		} else {
			$solution = GWF_Numeric::baseConvert($key, 2, 16);
			$slen = strlen($solution);
			$wlen = 128 / 4;
			$nlen = $wlen - $slen;
			$solution = str_repeat('0', $nlen) . $solution;
			$answer = strtoupper($answer);
			$solution = strtoupper($solution);
			if (($answer === $solution) || (substr($answer, 2) === $solution)) {
				return true;
			} else {
				echo WC_HTML::error('err_wrong');
			}
		}
	},
));
