<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'applet_content_html' => function($chall) {
		if (isset($_GET['applet'])) {
			return '<applet code="qmine/MainApplet.class" archive="qmine-o.jar" width="665" height="570">' . PHP_EOL .
			'<param name="permissions" value="sandbox"><p>Your Browser does not support Java-Applets.</p>' . PHP_EOL .
			'</applet>' . PHP_EOL;
		} else {
			return '<div>' . GWF_HTML::anchor('index.php?applet=yesplease', $chall->trans('java')) . '</div>';
		}
	},
), array(
	'before_check' => function($answer) {
		return sha1($answer);
	},
	'request' => function($chall, $answer) {
		if ($answer !== null && sha1($answer) === '8ef7979c3c0dd8e4837994b099ca9f9d817b7662') {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_obvious'));
		}
		return null;
	},
));
