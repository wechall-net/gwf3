<?php
$solution = false; // SRC: https://github.com/quangntenemy/wechall-xmas-2026
chdir("../../../");
require_once("challenge/html_head.php");
$title = 'The Path is the Proof';
html_head("Install: $title");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}
$score = 5;
$url = "/challenge/quangntenemy/the-path-is-the-proof/index.html";
$creators = "quangntenemy";
$tags = 'Special,Crypto';

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
