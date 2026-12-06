<?php
chdir("../../");
require_once("challenge/html_head.php");
if (!GWF_User::isAdminS()) {
	return;
}
$title = "Morsed";
$solution = require_once __DIR__ . '/solution.php';
$score = 6;
$url = "challenge/morsed";
$creators = "Gizmore";
$tags = "Stegano";
WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true, WC_Challenge::CHALL_CASE_I);
require_once("challenge/html_foot.php");
?>
