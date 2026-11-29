<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install Guesswork");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "Guesswork";
$solution = false;
$score = 1;
$url = "challenge/guesswork/index.php";
$creators = "Gizmore";
$tags = 'Exploit';

echo WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true, 0);

require_once("challenge/html_foot.php");
?>
