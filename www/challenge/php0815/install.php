<?php
chdir("../../");
require_once("challenge/html_head.php");
html_head("Install PHP 0815");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}

$title = "PHP 0815";
$solution = false;
$score = 3;
$url = "challenge/php0815/index.php";
$creators = "Gizmore";
$tags = 'PHP,Exploit';

echo WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
