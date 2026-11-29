<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install A Black Hats Tale Challenge");

if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "A Black Hats Tale";
$solution = false;
$score = 4;
$url = "challenge/blackhattale/index.php";
$creators = "Z";

htmlDisplayError(ChallengeTable::addChallenge($title, $solution, $score, $url, $creators));

require_once("challenge/html_foot.php");
?>
