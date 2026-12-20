<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/vuln.php';
WCChallenge::run(__DIR__, array(
	'timeout' => BLIGHT3_ATTEMPS,
	'consecutive' => BLIGHT3_CONSEC,
), array(
	'request' => function($chall, $answer) {
		if (Common::getGetString('reset') === 'me') {
			$response = '';
			if (false !== ($solution = blightGetHash())) {
				$response .= GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('msg_old_pass', array('solution' => $solution)));
			}
			blightReset(true);
			$response .= GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_reset'));
			echo $response;
			return array('handled' => true);
		}
		if (isset($_POST['inject'])) {
			blightInit();
			$password = Common::getPostString('injection');
			$attempt = blightAttemp() + 1;
			$success = blightVuln($password);
			$response = $success
				? GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_logged_in', array('attempts' => $attempt)))
				: GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_login', array('password' => $attempt)));
			blightSetAttempt($attempt);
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
			if ($attempt > (BLIGHT3_ATTEMPS + 1)) {
				return array('error' => $chall->trans('err_attempt', array('timeout' => $attempt, 'attempts' => (BLIGHT3_ATTEMPS + 1))));
			}
			if (blightTimeout()) {
				return array('error' => $chall->trans('err_too_slow'));
			}
			$solved = blightSolved();
			blightReset(false);
			if ($solved) {
				return true;
			}
			$have = GWF_Session::getOrDefault('BLIGHT3_CONSECUTIVE', '1');
			echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_consec_success', array('count' => BLIGHT3_CONSEC - $have)));
			return null;
		}
		return array('error' => $chall->trans('err_wrong', array('answer' => $attempt)));
	},
	'render' => function($chall) {
		?>
<div class="box box_c">
	<form method="post" action="index.php">
		<div><?php echo $chall->trans('th_injection'); ?>: <input name="injection" type="text" value="" /></div>
		<div><input name="inject" type="submit" value="<?php echo $chall->trans('btn_inject'); ?>" /></div>
	</form>
</div>
<?php
	},
));
