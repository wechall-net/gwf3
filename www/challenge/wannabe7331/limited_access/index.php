<?php
chdir('../../../');
define('GWF_PAGE_TITLE', 'Limited Access');
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE))) {
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 2, 'challenge/wannabe7331/limited_access/index.php', false);
}
$chall->showHeader();

echo GWF_Box::box($chall->lang('info', array('protected/protected.php', 'index.php?show=htaccess')), $chall->lang('title'));

if (Common::getGet('show') !== false) {
	$source =
		'[CODE title=.htaccess]' .
		file_get_contents('challenge/wannabe7331/limited_access/protected/.htaccess') .
		'[/CODE]';
	echo GWF_Box::box(GWF_Message::display($source));
}

echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>