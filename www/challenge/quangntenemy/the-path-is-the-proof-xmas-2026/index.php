<?php
chdir('../../../');
define('GWF_PAGE_TITLE', 'The Path is the Proof');
require_once('challenge/html_head.php');
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE))) {
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 5, 'challenge/quangntenemy/2020_Christmas_Special/index.php', false);
}
$chall->showHeader();

echo GWF_Box::box($chall->lang('info'), $chall->lang('title'));

echo $chall->copyrightFooter();

require_once('challenge/html_foot.php');
