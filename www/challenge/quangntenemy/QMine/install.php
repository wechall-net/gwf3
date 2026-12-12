<?php
chdir("../../../");
require_once("challenge/html_head.php");
$title = 'QMine';
html_head("Install: $title");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}
$solution = require __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/quangntenemy/QMine/index.php";
$creators = "quangntenemy";
$tags = 'Java,Special';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true, WC_Challenge::CHALL_CASE_I);

require_once("challenge/html_foot.php");
