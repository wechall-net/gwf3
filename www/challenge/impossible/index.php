<?php
define('FOOLSDAY_FILE', 'challenge/impossible/pr1mMmezz.php');
define('FOOLSDAY_TIMEOUT', 6);

chdir('../../');
define('GWF_PAGE_TITLE', '');
require_once('challenge/html_head.php');

$challname = 'Impossible n\'est pas français';
if (false === ($chall = WC_Challenge::getByTitle($challname))) {
	$chall = WC_Challenge::dummyChallenge($challname, 3, '/challenge/impossible/index.php');
}

if (Common::getGet('request')=='new_number') {
	die(foolsdayRequestChallenge());
}

$chall->showHeader();

if (false !== Common::getPost('solution')) {
	if (foolsdayCheckChallenge($chall)) {
		$chall->onChallengeSolved(GWF_Session::getUserID());
	}
}

echo GWF_Box::box($chall->lang('info', array(FOOLSDAY_TIMEOUT, 'index.php?request=new_number')));

$data = array(
	'solution' => array(GWF_Form::STRING, '', $chall->lang('th_solution')),
	'cmd' => array(GWF_Form::SUBMIT, $chall->lang('btn_submit')),
);
$form = new GWF_Form(Module_WeChall::instance(), $data);
echo $form->templateY($chall->lang('ft_solution', array($chall->display('chall_title'))));

echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');

# --- END OF PAGE --- #

function foolsdayRequestChallenge()
{
	$primes = foolsdayGetPrimes(rand(9, 11));
	GWF_Session::set('foolsday_answer', implode('', $primes));
	GWF_Session::set('foolsday_timestamp', time() + FOOLSDAY_TIMEOUT);
//	GWF_Session::commit(); # we will die soon.
	$question = '1';
	foreach ($primes as $prime)
	{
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
	$max = count($file)-2;
	return trim($file[rand(2, $max)]);
}

function foolsdayGetPrimes($count)
{
	$primes = array();
	for ($i = 0; $i < $count; $i++)
	{
		$primes[] = foolsdayGetPrime();
	}
	sort($primes);
	return $primes;
}


function foolsdayCheckChallenge(WC_Challenge $chall)
{
	if (!GWF_Session::exists('foolsday_answer')) {
		return htmlDisplayError($chall->lang('err_no_question'));
	}

	$answer = Common::getPost('solution');
	$correct = GWF_Session::get('foolsday_answer');
	$correctmsg = $chall->lang('correctmsg', array($correct));
	
	if (time() > GWF_Session::getOrDefault('foolsday_timestamp', time())) {
		htmlDisplayError($chall->lang('err_too_slow', array(FOOLSDAY_TIMEOUT)));
		return htmlDisplayError($correctmsg);
		
	}
	if ($answer !== $correct) {
		return htmlDisplayError($chall->lang('wrong').$correctmsg);
	}

	return true;
}
?>
