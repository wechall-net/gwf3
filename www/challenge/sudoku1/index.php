<?php
chdir("../../");
define('GWF_PAGE_TITLE', 'Sudoku I');
require_once("challenge/html_head.php");
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
$challTitle = "Sudoku I";
if (false === ($chall = WC_Challenge::getByTitle($challTitle))) {
	$chall = WC_Challenge::dummyChallenge($challTitle, 5, Common::getSelf());
}
$chall->showHeader();
$chall->onCheckSolution();
echo GWF_Box::box($chall->lang('info') . '<br/><img src="sudoku1.gif" />', $challTitle);
formSolutionbox($chall);
echo $chall->copyrightFooter();
require_once("challenge/html_foot.php");
?>