<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
define('WC_CYRM_TIMEOUT', 2.5);

function canYouReadMeCheckSolution($answer, WC_Challenge $chall)
{
	if (false === ($correct = GWF_Session::getOrDefault('cyrm_solution'))) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_no_request'));
		return null;
	}

	$timediff = microtime(true) - GWF_Session::get('cyrm_timeout');
	$taken = sprintf('%.03fs', $timediff);
	if ($correct !== $answer) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_wrong', array(
			'answer' => $answer,
			'solution' => $correct,
			'time_taken' => $taken,
		)));
		return null;
	}

	if ($timediff >= WC_CYRM_TIMEOUT) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_slow', array('timeout' => WC_CYRM_TIMEOUT . 's', 'time_taken' => $taken)));
		return null;
	}
	echo GWF_HTML::message('WeChall', $chall->trans('msg_correct', array('time_taken' => $taken)));
	return true;
}

WCChallenge::run(__DIR__, array('timeout' => WC_CYRM_TIMEOUT), array(
	'check' => function($answer, $chall) {
		return canYouReadMeCheckSolution($answer, $chall);
	},
	'render' => function() {
		echo '<div class="box box_c">' . PHP_EOL;
		echo '<img src="gimme.php" /><br/>' . PHP_EOL;
		echo '</div>' . PHP_EOL;
	},
));
