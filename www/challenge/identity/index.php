<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'before_check' => function($answer, $chall) {
		$answer = str_replace(array(' ', ','), '', $answer);
		$answer = strtolower($answer);
		return str_replace('049', '0', $answer);
	},
	'request' => function($chall, $answer) {
		if ($answer === null) {
			return null;
		}
		$user = GWF_Session::getUser();
		if (false === $user || $user->getLevel() < 500) {
			return array('handled' => true);
		}
		$normalizedAnswer = str_replace(array(' ', ','), '', strtolower($answer));
		$normalizedAnswer = str_replace('049', '0', $normalizedAnswer);
		if (strpos($normalizedAnswer, '17659598844') !== false) {
			echo GWF_HTML::error($chall->trans('title'), $chall->trans('err_home_phone'));
		}
		return null;
	},
	'render' => function($chall) {
		$score_needed = 500;
		$title = $chall->trans('title');
		$user = GWF_Session::getUser();
		if (false === $user) {
			echo GWF_HTML::error($title, $chall->trans('err_login'));
		} elseif ($user->getLevel() < $score_needed) {
			echo GWF_HTML::error($title, $chall->trans('err_score', array(
				'count' => $user->getLevel(),
				'count_needed' => $score_needed,
			)));
		} else {
			echo GWF_Box::box($chall->trans('info'), $title);
			formSolutionbox($chall);
		}
	},
));
