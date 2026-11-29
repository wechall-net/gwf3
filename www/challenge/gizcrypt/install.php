<?php
chdir("../../");
require_once("challenge/html_head.php");
if (!GWF_User::isAdminS()) {
	echo GWF_HTML::err('ERR_NO_PERMISSION');
	return;
}
$title = "GizCrypt";
$solution = false;
$score = 8;
$url = "challenge/gizcrypt/index.php";
$creators = "Gizmore";
$tags = 'Crypto';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);
require_once("challenge/html_foot.php");
?>