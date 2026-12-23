<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
require_once dirname(__DIR__) . '/secrets.php';

WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		return cpp_trap_check($answer, 13);
	},
	'request' => function($chall, $answer) {
		if ($answer === null) {
			return null;
		}
		$forbidden = array('main', 'victory', 'asm', '#', '&', '*', '%', '/', '_', '(', ',', 'popen', 'system', 'exec');
		foreach ($forbidden as $word) {
			if (strpos($answer, $word) !== false) {
				echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_forbidden'));
				return array('handled' => true);
			}
		}
		if (strlen($answer) > 19) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_maxlength'));
			return array('handled' => true);
		}
		if (preg_match('/[^\x20-\x7E\n]/', $answer)) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_nonascii'));
			return array('handled' => true);
		}
		if (strpos($answer, "\n") !== false) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_newline'));
			return array('handled' => true);
		}
		if (substr_count($answer, ';') > 1) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_semicolons'));
			return array('handled' => true);
		}
		return null;
	}
));
