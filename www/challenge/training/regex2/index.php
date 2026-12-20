<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

# Check it!
function ludde_is_satisfied(WC_Challenge $chall)
{
	# Missing POST var?
	if (!isset($_POST['username'])) {
		return $chall->trans('err_missing_var');
	}

	# Submitted a string?
	if (!is_string($_POST['username'])) {
		return $chall->trans('err_var_type');
	}

	# Valid username?
	if (!preg_match('/^[a-zA-Z]{1,16}$/', $_POST['username'])) {
		return $chall->trans('err_illegal_username', array('min_length' => 1, 'max_length' => 16));
	}

	# WTF! WTF! WTF!
	if (strlen($_POST['username']) > 16) {
		return true;
	}

	# Normal, OK and no error :)
	return false;
}

WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		if (!isset($_POST['submit'])) {
			return null;
		}
		$result = ludde_is_satisfied($chall);
		if ($result === true) {
			return true;
		}
		if ($result === false) {
			echo GWF_HTML::message(GWF_PAGE_TITLE, $chall->trans('msg_ok', array('username' => $_POST['username'])), false);
			return array('handled' => true);
		}
		echo GWF_HTML::error(GWF_PAGE_TITLE, $result, false);
		return array('handled' => true);
	},
));
