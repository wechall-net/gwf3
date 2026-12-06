<?php
chdir('../../');
define('GWF_PAGE_TITLE', 'Table Names');
require_once('challenge/html_head.php');
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
$solution = require __DIR__ . '/solution.php';

if (false === ($chall = WC_Challenge::getByTitle('Table Names'))) {
	$chall = WC_Challenge::dummyChallenge('Table Names', 6, 'challenge/table_names/index.php', $solution);
}
$chall->showHeader();

$chall->onCheckSolution();

echo GWF_Box::box($chall->lang('mission_i', array('challenge.php')), $chall->lang('mission_t'));

formSolutionbox($chall);
echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>
