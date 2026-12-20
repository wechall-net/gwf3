<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
define('FOOLSDAY_TIMEOUT', 6);

function foolsdayRequestChallenge()
{
	if (!is_readable(FOOLSDAY_FILE) || filesize(FOOLSDAY_FILE) === 0) {
		return GWF_HTML::error('Impossible', 'The prime number data is unavailable.', false);
	}
	$primes = foolsdayGetPrimes(rand(9, 11));
	GWF_Session::set('foolsday_answer', implode('', $primes));
	GWF_Session::set('foolsday_timestamp', time() + FOOLSDAY_TIMEOUT);
	// GWF_Session::commit(); # we will die soon.
	$question = '1';
	foreach ($primes as $prime) {
		$question = bcmul($question, $prime);
	}
	return $question;
}

function foolsdayGetPrime()
{
	static $file = false;
	if ($file === false) {
		$file = file(FOOLSDAY_FILE);
	}
	$max = count($file) - 1;
	return trim($file[rand(0, $max)]);
}

function foolsdayGetPrimes($count)
{
	$primes = array();
	for ($i = 0; $i < $count; $i++) {
		$primes[] = foolsdayGetPrime();
	}
	sort($primes);
	return $primes;
}

function foolsdayCheckChallenge(WC_Challenge $chall)
{
	if (!GWF_Session::exists('foolsday_answer')) {
		return htmlDisplayError($chall->trans('err_no_question'));
	}
	$answer = Common::getPost('solution');
	$correct = GWF_Session::get('foolsday_answer');
	$correctmsg = $chall->trans('correctmsg', array('solution' => $correct));
	if (time() > GWF_Session::getOrDefault('foolsday_timestamp', time())) {
		htmlDisplayError($chall->trans('err_too_slow', array('timeout' => FOOLSDAY_TIMEOUT)));
		return htmlDisplayError($correctmsg);
	}
	if ($answer !== $correct) {
		return htmlDisplayError($chall->trans('wrong') . $correctmsg);
	}
	return true;
}

$chall = WCChallenge::load(__DIR__);
if ($chall === false) {
	return;
}
if (Common::getGet('request') === 'new_number') {
	echo foolsdayRequestChallenge();
	exit;
}

WCChallenge::run(__DIR__, array('timeout' => FOOLSDAY_TIMEOUT), array(
	'request' => function($chall) {
		if (false !== Common::getPost('solution') && foolsdayCheckChallenge($chall)) {
			$chall->onChallengeSolved(GWF_Session::getUserID());
		}
		return array('handled' => true);
	},
	'render' => function($chall) {
		$data = array(
			'solution' => array(GWF_Form::STRING, '', $chall->trans('th_solution')),
			'cmd' => array(GWF_Form::SUBMIT, $chall->trans('btn_submit')),
		);
		$form = new GWF_Form(Module_WeChall::instance(), $data);
		echo $form->templateY($chall->trans('ft_solution', array('challenge_title' => $chall->display('chall_title'))));
	},
));
