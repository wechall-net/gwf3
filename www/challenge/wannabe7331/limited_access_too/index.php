<?php
chdir('../../../');
define('GWF_PAGE_TITLE', 'Limited Access Too');
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE))) {
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 2, 'challenge/wannabe7331/limited_access_too/index.php', false);
}
$chall->showHeader();

$chall1 = GWF_WEB_ROOT . 'challenge/wannabe7331/limited_access/index.php';
echo GWF_Box::box($chall->lang('info', array($chall1, 'protected/protected.php', 'index.php?show=htaccess')), $chall->lang('title'));

if (Common::getGet('show') !== false) {
	$source =
		'[CODE title=.htaccess]' .
		file_get_contents('challenge/wannabe7331/limited_access_too/protected/.htaccess') .
		'[/CODE]';
	echo GWF_Box::box(GWF_Message::display($source));
}

echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>