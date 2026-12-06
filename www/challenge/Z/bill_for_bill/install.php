<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("[WeChall] Install Bill4Bill");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("You need to be admin");
}
$title = "bill for Bill";
$solution = require_once __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/bill_for_bill/index.php";
$creators = "Z";
$tags = 'Cracking,Storyline';
WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);
require_once("challenge/html_foot.php");
?>
