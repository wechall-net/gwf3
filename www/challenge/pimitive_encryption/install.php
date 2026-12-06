<?php
chdir("../../");
require_once("challenge/html_head.php");
$title = 'Pimitive Encryption';
html_head("Install: $title");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}
$solution = require __DIR__ . '/solution.php';
$score = 4;
$url = "challenge/pimitive_encryption/index.php";
$creators = "gizmore";
$tags = 'Crypto,Logic';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
