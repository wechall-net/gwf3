<?php
chdir('../../');
define('GWF_PAGE_TITLE', 'Table Names');
require_once('challenge/html_head.php');
require(GWF_CORE_PATH . 'module/WeChall/solutionbox.php');
$solution = require __DIR__ . '/solution.php';

if (false === ($chall = WC_Challenge::getByTitle('Table Names'))) {
	$chall = WC_Challenge::dummyChallenge('Table Names', 6, 'challenge/table_names/index.php', $solution);
}
$chall->showHeader();
$chall->onCheckSolution();

require_once __DIR__ . '/secrets.php';
tablenames_login($chall);
?>
<div class="box box_c">
<form action="challenge.php" method="get">
<div><?php echo $chall->lang('username'); ?>: <input type="text" name="username" value="" /></div>
<div><?php echo $chall->lang('password'); ?>: <input type="text" name="password" value="" /></div>
<div><input type="submit" name="login" value="<?php echo $chall->lang('login'); ?>" /></div>
</form>
</div>
<?php
formSolutionbox($chall);
echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>
