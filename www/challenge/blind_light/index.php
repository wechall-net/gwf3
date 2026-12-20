<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/vuln.php';
WCChallenge::run(__DIR__, array(
	'attempts' => BLIGHT_ATTEMPS,
), array(
	'request' => function($chall) {
		if (Common::getGetString('reset') === 'me') {
			blightReset();
			echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_reset'));
			return array('handled' => true);
		}
		if (isset($_POST['inject'])) {
			blightInit();
			$password = Common::getPostString('injection');
			$success = blightVuln($password);
			$attempt = blightAttemp() + 1;
			blightSetAttempt($attempt);

			if ($success) {
				$response = GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_logged_in', array('username' => $attempt)));
			} else {
				$response = GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_login', array('attempts' => $attempt)));
			}
			echo $response;
			return array('handled' => true);
		}
		return null;
	},
	'check' => function($answer, $chall) {
		blightInit();
		$solution = blightGetHash();
		$attempt = blightAttemp();
		if (!strcasecmp($answer, $solution)) {
			if ($attempt > (BLIGHT_ATTEMPS + 1)) {
				$error = $chall->trans('err_attempt', array('timeout' => $attempt, 'attempts' => (BLIGHT_ATTEMPS + 1)));
				blightReset();
				return array('error' => $error);
			}
			blightReset();
			return array('solved' => true);
		}
		return array('error' => $chall->trans('err_wrong', array('answer' => $attempt)));
	},
	'render' => function($chall) {
		echo '<div class="box box_c">';
		echo '<form method="post" action="index.php">';
		echo '<div>' . $chall->trans('th_injection') . ': <input name="injection" type="text" value="" /></div>';
		echo '<div><input name="inject" type="submit" value="' . $chall->trans('btn_inject') . '" /></div>';
		echo '</form>';
		echo '</div>';
	},
));
