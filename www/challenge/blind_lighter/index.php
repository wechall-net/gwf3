<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/vuln.php';
WCChallenge::run(__DIR__, array(
	'attempts' => BLIGHT2_ATTEMPS,
	'consecutive' => BLIGHT2_CONSEC,
), array(
	'request' => function($chall, $answer) {
		if (Common::getGetString('reset') === 'me') {
			if (false !== ($solution = blightGetHash())) {
				echo GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('msg_old_pass', array('solution' => $solution)));
			}
			blightReset(true);
			echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_reset'));
		} elseif (isset($_POST['mybutton'])) {
			blightInit();
			$solution = blightGetHash();
			$attempt = blightAttemp();

			if (!strcasecmp($answer, $solution)) {
				if ($attempt > (BLIGHT2_ATTEMPS + 1)) {
					echo GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_attempt', array('timeout' => $attempt, 'attempts' => (BLIGHT2_ATTEMPS + 1))));
				} elseif (blightTimeout()) {
					echo GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_too_slow'));
				} else {
					if (blightSolved()) {
						$chall->onChallengeSolved(GWF_Session::getUserID());
					} else {
						$have = GWF_Session::getOrDefault('BLIGHT2_CONSECUTIVE', '1');
						$need = BLIGHT2_CONSEC - $have;
						echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_consec_success', array('count' => $need)));
					}
					blightReset(false);
				}
			} else {
				echo GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_wrong', array('answer' => $attempt)));
			}
		} elseif (isset($_POST['inject'])) {
			blightInit();
			$password = Common::getPostString('injection');
			$success = blightVuln($password);
			$attempt = blightAttemp() + 1;

			if ($success) {
				echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_logged_in', array('username' => $attempt)));
			} else {
				echo GWF_HTML::error(GWF_PAGE_TITLE, $chall->trans('err_login', array('attempts' => $attempt)));
			}

			blightSetAttempt($attempt);
		} else {
			return null;
		}
		return array('handled' => true);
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
