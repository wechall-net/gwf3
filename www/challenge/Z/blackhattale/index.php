<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';

if (blackhat_has_key()) {
	define('NO_HEADER_PLEASE', true);
}

WCChallenge::run(__DIR__, array(), array(
	'before_header' => function() {
		if (blackhat_has_key()) {
			GWF_Website::redirect(GWF_WEB_ROOT . BLACKHAT_LOGIN_URL);
			die();
		}
	},
	'request' => function($chall) {
		if (Common::getGet('key') !== false) {
			echo GWF_HTML::error('Black Hat Tale', $chall->trans('bad'));
		}
		return array('handled' => true);
	},
	'render' => function($chall) {
		?>
<div>
<form action="index.php" method="get">
<?php echo $chall->trans('input'); ?>:
<INPUT TYPE="text" size=20 NAME="key">
<INPUT TYPE="submit" VALUE="submit" name="submit">
</form>
</div>
        <?php
	},
));
