<?php
chdir("../../");
require_once("challenge/html_head.php");
$title = 'Impossible n\'est pas français';
html_head('Install '.$title);
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$solution = require_once __DIR__.'/solution.php';
$score = 3;
$url = "challenge/impossible/index.php";
$creators = "CommComm";

htmlDisplayError(ChallengeTable::addChallenge($title, $solution, $score, $url, $creators));

require_once("challenge/html_foot.php");
?>
