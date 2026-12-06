<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install Flow Over Astronomy");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "Flow Over Astronomy";
$solution = require_once __DIR__ . '/solution.php';
$score = 3;
$url = "challenge/FlowOverAstronomy/index.php";
$creators = "anto";

htmlDisplayError(ChallengeTable::addChallenge($title, $solution, $score, $url, $creators));

require_once("challenge/html_foot.php");
