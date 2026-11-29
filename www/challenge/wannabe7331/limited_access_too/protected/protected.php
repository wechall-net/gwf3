<?php
chdir('../../../../');
define('GWF_PAGE_TITLE', 'Limited Access Too');
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE))) {
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 2, 'challenge/wannabe7331/limited_access_too/index.php', false);
}

$chall->onChallengeSolved(GWF_Session::getUserID());

echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>