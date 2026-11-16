<?php
require_once dirname(__DIR__) . '/WCChallenge.php';

function letterwormCheckSolution($answer, WC_Challenge $chall)
{
	if (false === ($correct = GWF_Session::getOrDefault('lw_solution'))) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_no_req'));
		return null;
	}

	$maxtime = 4.5;
	$timediff = microtime(true) - GWF_Session::getOrDefault('lw_timeout', 0);
	if ($answer !== $correct) {
		GWF_Session::remove('lw_timeout');
		GWF_Session::remove('lw_solution');
		echo GWF_HTML::error('WeChall', $chall->trans('err_wrong', array(
			'answer' => $answer,
			'solution' => $correct,
			'elapsed' => $timediff,
			'timeout' => $maxtime,
		)));
		return null;
	}

	if ($timediff >= $maxtime) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_slow', array('timeout' => $maxtime, 'elapsed' => $timediff)));
		return null;
	}

	echo GWF_HTML::message('WeChall', $chall->trans('msg_correct', array('elapsed' => $timediff)));
	return true;
}

WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		return letterwormCheckSolution($answer, $chall);
	},
	'render' => function() {
		?>
<div class="box box_c">
<iframe src="generate.php" scrolling="auto" style="margin: 10px; padding: 5px; height: 320px;"></iframe>
</div>
        <?php
	},
));
