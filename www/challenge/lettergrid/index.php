<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
define('LETTERGRID_MAX_TIME', 4.5);

function lettergridCheckSolution($answer, WC_Challenge $chall)
{
	if (false === ($correct = GWF_Session::getOrDefault('lg_solution'))) {
		echo GWF_HTML::error('WeChall', $chall->trans('err_no_req'));
		return null;
	}

	$maxtime = LETTERGRID_MAX_TIME;
	$timediff = microtime(true) - GWF_Session::getOrDefault('lg_timeout', 0);
	if ($correct !== $answer) {
		GWF_Session::remove('lg_timeout');
		GWF_Session::remove('lg_solution');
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

WCChallenge::run(__DIR__, array('time' => LETTERGRID_MAX_TIME), array(
	'check' => function($answer, $chall) {
		return lettergridCheckSolution($answer, $chall);
	},
	'render' => function() {
		?>
<div class="box box_c">
<iframe src="generate.php" scrolling="auto"></iframe>
</div>
        <?php
	},
));
