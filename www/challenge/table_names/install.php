<?php
chdir("../../");
require_once("challenge/html_head.php");
//html_head("Install Addslashes");
if (!GWF_User::isAdminS()) {
	echo GWF_HTML::err('ERR_NO_PERMISSION');
	return;
}

$title = "Table Names";
$solution = require __DIR__ . '/solution.php';
$score = 6;
$url = "challenge/table_names/index.php";
$creators = "Gizmore";
$tags = 'MySQL,Exploit';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags);

require_once("challenge/html_foot.php");
?>
