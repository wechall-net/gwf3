<?php
chdir('../../');
define('GWF_PAGE_TITLE', 'Tracks');
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE))) {
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 4, 'challenge/tracks/index.php', false);
}
$chall->showHeader();

if (false === ($jjk = GWF_User::getByName('jjk')))
{
	$jjk = 'jjk';
}
else
{
	$jjk = sprintf('<a href="%s">jjk</a>', $jjk->getProfileHREF());
}

if (false === ($dloser = GWF_User::getByName('dloser')))
{
	$dloser = 'dloser';
}
else
{
	$dloser = sprintf('<a href="%s">dloser</a>', $dloser->getProfileHREF());
}

echo GWF_Box::box($chall->lang('info', array('votes.php', $jjk, $dloser)), $chall->lang('title'));

echo $chall->copyrightFooter();

require_once('challenge/html_foot.php');
?>