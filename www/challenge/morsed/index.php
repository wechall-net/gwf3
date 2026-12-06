<?php
chdir("../../");
define('GWF_PAGE_TITLE', 'Morsed');
require_once("challenge/html_head.php");
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
if (false === ($chall = WC_Challenge::getByTitle('Morsed'))) {
	$chall = WC_Challenge::dummyChallenge('Morsed');
}
$chall->showHeader();
$chall->onCheckSolution();
htmlTitleBox($chall->lang('title'), $chall->lang('info', array('morsed.png')));
formSolutionbox($chall);
echo $chall->copyrightFooter();
require_once("challenge/html_foot.php");
?>
