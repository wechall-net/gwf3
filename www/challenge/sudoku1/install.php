<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("[WeChall] Install Sudoku I");

if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("You need to be admin");
}
$title = "Sudoku I";
$solution = require __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/sudoku1";
$creators = "Gizmore";
$tags = 'Logic';
WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true, WC_Challenge::CHALL_CASE_I);
require_once("challenge/html_foot.php");
?>
