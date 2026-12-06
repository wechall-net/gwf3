<?php
chdir('../../../');
define('GWF_PAGE_TITLE', 'QMine');
require_once('challenge/html_head.php');
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
$solution = require __DIR__ . '/solution.php';
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE)))
{
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 3, 'challenge/quangntenemy/QMine/index.php', $solution);
}
$chall->showHeader();

if (isset($_POST['answer']))
{
	$answ = $_POST['answer'];
	$_POST['answer'] = sha1($_POST['answer']);
	if ($_POST['answer'] === '8ef7979c3c0dd8e4837994b099ca9f9d817b7662')
	{
		echo GWF_HTML::error($chall->getTitle(), $chall->lang('err_obvious'));
	}
	$chall->onCheckSolution();
	$_POST['answer'] = $answ;
}

echo GWF_Box::box($chall->lang('info'), $chall->lang('title'));

if (isset($_GET['applet']))
{
	echo '<applet code="qmine/MainApplet.class" archive="qmine-o.jar" width="665" height="570">' . PHP_EOL;
	echo '<param name="permissions" value="sandbox">' . PHP_EOL;
	echo '</applet>' . PHP_EOL;
} else
{
	echo '<div>';
	echo GWF_HTML::anchor('index.php?applet=yesplease', $chall->lang('java'));
	echo '</div>';
}

formSolutionbox($chall);

echo $chall->copyrightFooter();

require_once('challenge/html_foot.php');
