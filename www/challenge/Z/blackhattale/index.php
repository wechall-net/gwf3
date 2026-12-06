<?php

chdir("../../../");
require_once("challenge/gwf_include.php");
$levels = require_once __DIR__ . '/levels.php';
if ($levels[0]['key'] === ($key = Common::getGet('key'))) {
	GWF_Website::redirect(GWF_WEB_ROOT . $levels[0]['url']);
	die();
}

define('GWF_PAGE_TITLE', 'A Black Hats Tale');
require_once("challenge/html_head.php");

if (false === ($chall = WC_Challenge::getByTitle("A Black Hats Tale"))) {
	$chall = WC_Challenge::dummyChallenge("A Black Hats Tale");
}

?>
<?php echo $chall->showHeader(); ?>

<?php
if ($key !== false) {
	echo GWF_HTML::error('Black Hat Tale', $chall->lang('bad'));
}

echo GWF_Box::box($chall->lang('info', array('wpa_psk.cap')));
?>
<div>
<form action="index.php" method="get">
<?php echo $chall->lang('input'); ?>:
<INPUT TYPE="text" size=20 NAME="key">
<INPUT TYPE="submit" VALUE="submit" name="submit">
</form>
</div>
<?php
echo $chall->copyrightFooter();
require_once("challenge/html_foot.php");
?>
