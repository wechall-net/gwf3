<?php
chdir("../../");
require_once("challenge/html_head.php");
//html_head("Install Addslashes");
if (!GWF_User::isAdminS()) {
	echo GWF_HTML::err('ERR_NO_PERMISSION');
	return;
}

$title = "Addslashes";
$solution = false;
$score = 5;
$url = "challenge/addslashes/index.php";
$creators = "Gizmore";
$tags = 'MySQL,PHP,Exploit';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags);

require_once("challenge/html_foot.php");
?>
