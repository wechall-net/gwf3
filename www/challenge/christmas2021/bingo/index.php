<?php
chdir('../../../');
define('GWF_PAGE_TITLE', '2021 Christmas BiNgO');
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle(GWF_PAGE_TITLE)))
{
	$chall = WC_Challenge::dummyChallenge(GWF_PAGE_TITLE, 2, 'challenge/christmas2021/bingo/index.php', false);
}
$chall->showHeader();

$N3t = 'https://www.youtube.com/watch?v=N3tRFayqVtk';
echo GWF_Box::box($chall->lang('info', [$N3t]), $chall->lang('title'));

echo $chall->copyrightFooter();

require_once('challenge/html_foot.php');
