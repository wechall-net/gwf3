<?php
define('TIMELIMIT', 1.337);
if (isset($_GET['action']) && is_string($_GET['action']) && $_GET['action'] === 'request') {
	define('NO_HEADER_PLEASE', true);
}
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

function prog2NextQuestion(WC_Challenge $chall)
{
	if (false === ($user = GWF_Session::getUser())) {
		die($chall->trans('err_login'));
	}
	$solution = GWF_Random::randomKey(rand(9, 12));
	GWF_Session::set('prog2_solution', $solution);
	GWF_Session::set('prog2_timeout', microtime(true));
	//      GWF_Session::commit();
	die($solution);
}

function prog2CheckResult($answer, WC_Challenge $chall)
{
	if (false === ($user = GWF_Session::getUser())) {
		die($chall->trans('err_login'));
	}
	$solution = GWF_Session::getOrDefault('prog2_solution', false);
	$startTime = GWF_Session::getOrDefault('prog2_timeout', false);
	if ($solution === false || $startTime === false) {
		die($chall->trans('err_no_request'));
	}
	$back = '';
	if (trim($answer) !== $solution) {
		$back .= $chall->trans('err_wrong', array('answer' => $answer, 'message' => $solution));
	} else {
		$back .= $chall->trans('msg_correct');
	}
	$timeNeeded = microtime(true) - $startTime;
	if ($timeNeeded > TIMELIMIT) {
		return $back . ' ' . $chall->trans('err_timeout', array('timeout' => sprintf('%.02f', $timeNeeded), 'max_time' => TIMELIMIT));
	}
	return trim($answer) === $solution ? true : $back;
}

// The request endpoint is handled before normal page rendering starts.
$chall = WCChallenge::load(__DIR__);
if (isset($_GET['action']) && is_string($_GET['action']) && $_GET['action'] === 'request') {
	prog2NextQuestion($chall);
}

WCChallenge::run(__DIR__, array(
	'message' => function() {
		return Common::getAbsoluteURL('challenge/training/programming1/index.php') . '?answer=the_message';
	},
), array(
	'check' => function($answer, $chall) {
		if ($answer === '') {
			echo GWF_HTML::error('WeChall', $chall->trans('err_no_answer'));
			return null;
		}
		$result = prog2CheckResult($answer, $chall);
		if ($result === true) {
			return true;
		}
		echo GWF_HTML::error('WeChall', $result, false);
		return null;
	},
));
