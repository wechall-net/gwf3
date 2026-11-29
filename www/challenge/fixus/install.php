<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install FixUs");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "Fix Us";
$solution = false;
$score = 5;
$url = "challenge/fixus/index.php";
$creators = "Z,Gizmore";
$tags = 'Exploit,PHP';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>