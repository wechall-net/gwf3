<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install htmlspecialchars");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "htmlspecialchars";
$solution = false;
$score = 5;
$url = "challenge/htmlspecialchars/index.php";
$creators = "Kender,Gizmore";
$tags = 'Exploit,XSS,PHP';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
