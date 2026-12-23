<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
require_once dirname(__DIR__) . '/secrets.php';

WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		return cpp_trap_check($answer, 8);
	},
	'request' => function($chall, $answer) {
		if ($answer === null) {
			return null;
		}
		$forbidden = array('main', 'asm', 'puts', 'printf', 'putc', 'write', 'builtin', '#', '*', '&', '_', ';', '%', '\\', 'popen', 'system', 'exec');
		foreach ($forbidden as $word) {
			if (strpos($answer, $word) !== false) {
				echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_forbidden'));
				return array('handled' => true);
			}
		}
		if (strlen($answer) > 42) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_maxlength'));
			return array('handled' => true);
		}
		if (preg_match('/[^\x20-\x7E\n]/', $answer)) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_nonascii'));
			return array('handled' => true);
		}
		if (substr_count($answer, ';') > 0) {
			echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_semicolons'));
			return array('handled' => true);
		}
		return null;
	}
));
