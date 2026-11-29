<?php
chdir("../../../");
define('GWF_PAGE_TITLE', 'PHP 0816');
require_once("challenge/html_head.php");
html_head("Install PHP 0816");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "PHP 0816";
$solution = require __DIR__.'/solution.php';
$score = 5;
$url = "challenge/php0816/index.php";
$creators = "Gizmore";

htmlDisplayError(ChallengeTable::addChallenge($title, $solution, $score, $url, $creators));

require_once("challenge/html_foot.php");
?>
