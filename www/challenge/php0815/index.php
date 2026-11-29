<?php
chdir('../../');
define('GWF_PAGE_TITLE', 'PHP 0815');
require_once __DIR__.'/secrets.php';
require_once('challenge/html_head.php');
if (false === ($chall = WC_Challenge::getByTitle('PHP 0815'))) {
	$chall = WC_Challenge::dummyChallenge('PHP 0815');
}

$chall->showHeader();

if (Common::getPost('cmd') === 'Fix It')
{
	if (php0815Check(Common::getPost('answer'), $chall)) {
		php0815Solved($chall); 
	}
	else {
		htmlDisplayError('Wrong :(');
	}
}

$title = $chall->lang('title'); #'PHP 0815 challenge';
$msg = $chall->lang('info', array('code.php'));
htmlTitleBox($title, $msg);

$msg = '[PHP]'.file_get_contents('challenge/php0815/code.php').'[/PHP]';

echo GWF_Box::box(GWF_Message::display($msg, true, false, false));

$sol1 = $sol2 = '';

?>

<div class="box box_c">
<form method="post"><?php #Session::CSRF(); ?>
<div><input type="text" name="answer" size="5" value="<?php echo $sol1; ?>" /></div>
<div><input type="submit" name="cmd" value="Fix It" /></div>
</form>
</div>

<?php 
echo $chall->copyrightFooter();
require_once 'challenge/html_foot.php';
?>
