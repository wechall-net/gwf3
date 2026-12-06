<?php
chdir("../../../");
define('GWF_PAGE_TITLE', 'Bill for Bill');
require_once("challenge/html_head.php");
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
if (false === ($chall = WC_Challenge::getByTitle("bill for Bill"))) {
	$chall = WC_Challenge::dummyChallenge('bill for Bill', 4, 'challenge/bill_for_bill/index.php', require_once __DIR__ . '/solution.php');
}
$chall->showHeader();
$chall->onCheckSolution();
echo GWF_Box::box($chall->lang('info', array('index2.php')));
formSolutionbox($chall);
echo $chall->copyrightFooter();
require_once("challenge/html_foot.php");
?>
