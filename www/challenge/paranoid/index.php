<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		if (isset($_POST['submit'])) {
			paranoid_check($chall, $answer);
		}
	},
	'render' => function($chall) {
		echo '<div class="box box_c">' . PHP_EOL;
		$text = paranoid_text();
		$line = GWF_Session::getOrDefault('paranoid_line', 0);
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
	},
));
