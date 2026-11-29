<?php
chdir("../../../");
require_once('challenge/html_head.php');
$title = 'Limited Access Too';
html_head("Install: $title");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}
$solution = false;
$score = 2;
$url = "challenge/wannabe7331/limited_access_too/index.php";
$creators = "wannabe7331";
$tags = 'Exploit,HTTP';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
