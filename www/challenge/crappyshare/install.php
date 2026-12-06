<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install Upload Please");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = 'Crappyshare';
$solution = require_once __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/crappyshare/index.php";
$creators = "Gizmore";
$tags = 'Exploit,PHP';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
