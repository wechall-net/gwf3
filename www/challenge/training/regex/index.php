<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(
	'level' => function() { return GWF_Session::getOrDefault('WCC_T_REGEX', 1); },
	'info_html' => function(WC_Challenge $chall) {
		$level = GWF_Session::getOrDefault('WCC_T_REGEX', 1);
		return $chall->trans('info_' . $level);
	},
), array(
	'check' => function($answer, $chall) {
		$level = GWF_Session::getOrDefault('WCC_T_REGEX', 1);

		$function = 'train_regex_level_' . $level;

		# Users can cause errors... don`t die :) (thx busyr
		GWF_Debug::setMailOnError(false);
		GWF_Debug::setDieOnError(false);
		$solved = call_user_func($function, $chall, $answer);
		GWF_Debug::setMailOnError(true);
		GWF_Debug::setDieOnError(true);

		if ($solved === true) {
			$level++;
			$next_func = 'train_regex_level_' . $level;
			$challengeSolved = false;
			if (!function_exists($next_func)) {
				echo GWF_HTML::message('WeChall', $chall->trans('msg_solved'), false);
				$level = 1;
				$challengeSolved = true;
			} else {
				echo GWF_HTML::message('WeChall', $chall->trans('msg_next_level'), false);
			}

			GWF_Session::set('WCC_T_REGEX', $level);
			if ($challengeSolved) {
				return true;
			}
		} else {
			echo GWF_HTML::error('WeChall', $chall->trans('err_wrong'), false);
		}
	},
));
