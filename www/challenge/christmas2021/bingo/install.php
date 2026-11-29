<?php
$solution = false;
chdir("../../../");
require_once("challenge/html_head.php");
$title = '2021 Christmas BiNgO';
html_head("Install: $title");
if (!GWF_User::isAdminS())
{
	return htmlSendToLogin("Better be admin!");
}
$score = 2;
$url = "challenge/christmas2021/bingo/index.php";
$creators = "gizmore";
$tags = 'Coding,Math';
$verbose = true;
GWF_ForumBoard::init(false, true);
WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, $verbose);

require_once("challenge/html_foot.php");
