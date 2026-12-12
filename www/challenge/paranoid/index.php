<?php
chdir('../../'); # chroot to web root
define('GWF_PAGE_TITLE', 'Paranoid'); # Wrapper hack
require_once __DIR__ . '/secrets.php';
$solution = require_once __DIR__ . '/solution.php';
require_once('challenge/html_head.php'); # output start of website

# Get the challenge
if (false === ($chall = WC_Challenge::getByTitle('Paranoid'))) {
	$chall = WC_Challenge::dummyChallenge('Paranoid', 3, 'challenge/paranoid/index.php', $solution, WC_Challenge::CHALL_CASE_I);
}
# And display the header
$chall->showHeader();

$text = paranoid_text();

echo GWF_Box::box($chall->lang('mission_i'), $chall->lang('mission_t'));

echo '<div class="box box_c">' . PHP_EOL;
$line = GWF_Session::getOrDefault('paranoid_line', 0);
if (isset($_POST['submit'])) {
	$send_captcha = strtoupper(Common::getPost('captcha', ''));
	if ($send_captcha !== strtoupper($text[$line])) {
		echo GWF_HTML::err('ERR_WRONG_CAPTCHA');
	} elseif (strtoupper(Common::getPostString('answer')) === $solution) {
		$chall->onChallengeSolved(GWF_Session::getUserID());
		$line = 0;
	} else {
		echo GWF_HTML::error('Paranoid', WC_HTML::lang('err_wrong'));
		$line++;
	}
}
$line = $line % count($text);
$txt = strtoupper($text[$line]);
$_GET['chars'] = $txt;
GWF_Session::set('php_captcha', $txt);
//$onclick = sprintf(' onclick="this.src=\'%simg/captcha.php?\'+(new Date()).getTime();"', GWF_WEB_ROOT);
$onclick = sprintf(' onclick="this.src=\'%sCaptcha/\'+(new Date()).getTime();"', GWF_WEB_ROOT);
$captcha = sprintf('<img src="%sCaptcha/%s" title="captcha" alt="captcha"%s />', GWF_WEB_ROOT, $txt, $onclick);
echo GWF_Form::start();
echo sprintf('<div>%s:&nbsp;<input type="text" name="answer" value="" /></div>', WC_HTML::lang('th_solution')) . PHP_EOL;
echo sprintf('<div>%s%s:&nbsp;<input type="text" name="captcha" value="" />%s</div>', GWF_HTML::lang('th_captcha1'), GWF_Button::tooltip(GWF_HTML::lang('tt_captcha2')), $captcha) . PHP_EOL;
echo sprintf('<div><input type="submit" name="submit" value="%s" /></div>', WC_HTML::lang('btn_solve')) . PHP_EOL;
echo GWF_Form::end();

echo '</div>' . PHP_EOL;

GWF_Session::set('paranoid_line', $line);

# Print Challenge Footer
echo $chall->copyrightFooter();
# Print end of website
require_once('challenge/html_foot.php');
?>

