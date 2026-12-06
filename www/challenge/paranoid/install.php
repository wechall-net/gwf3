<?php
chdir("../../");
require_once("challenge/html_head.php");
if (!GWF_User::isAdminS()) {
	echo GWF_HTML::err('ERR_NO_PERMISSION');
	return;
}
$title = "Paranoid";
$solution = require_once __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/paranoid/index.php";
$creators = "Gizmore";
$tags = 'Stegano';
WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true, WC_Challenge::CHALL_CASE_I);
require_once("challenge/html_foot.php");
?>
