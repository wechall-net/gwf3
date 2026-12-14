<?php
chdir("../../");
require_once("challenge/html_head.php");
$title = 'Tracks';
html_head("Install: $title");
if (!GWF_User::isAdminS()) {
	return htmlSendToLogin("Better be admin !");
}
$solution = false;
$score = 4;
$url = "challenge/tracks/index.php";
$creators = "Gizmore";
$tags = 'HTTP';

require_once 'challenge/tracks/MySession.php';
require_once 'challenge/tracks/MyVotes.php';
if (false === GDO::table('MySession')->createTable(true))
{
	die('Oops1');
}
if (false === GDO::table('MyVotes')->createTable(true))
{
	die('Oops2');
}

WC_Challenge::installChallenge($title, $solution, $score, $url, $creators, $tags, true);

require_once("challenge/html_foot.php");
?>
