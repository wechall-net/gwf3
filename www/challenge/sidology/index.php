<?php
chdir("../../");
define('GWF_PAGE_TITLE', 'Sidology');
require_once __DIR__ . '/secrets.php';
require_once("challenge/html_head.php");
require_once GWF_CORE_PATH . 'module/WeChall/solutionbox.php';

if (false === ($chall = WC_Challenge::getByTitle("Sidology"))) {
	$chall = WC_Challenge::dummyChallenge("Sidology");
}
$chall->showHeader();

echo GWF_Box::box($chall->lang('info', array('sidchall.zip')), $chall->lang('title'));
?>

<div class="box box_c"><?php echo $chall->lang('copy'); ?></div>

<?php
if (false !== ($solution = Common::getPost("answer"))) {
	sidology_check($chall, $solution);
}

formSolutionbox($chall);
require_once ("challenge/html_foot.php");
