<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

function preg_evasion_request(WC_Challenge $chall)
{
	# Your trigger
	if (isset($_POST['hackit']) && isset($_POST['text']) && is_string($_POST['text'])) {
		# Let's examine your POST
		$text = $_POST['text'];

		# Not Evil?
		if (the_preg_match($chall, $text)) {
			# But Evil?
			if (the_strpos($chall, $text)) {
				# Try to get here!
				$chall->onChallengeSolved(GWF_Session::getUserID());
			}
		}
	}
}

/**
 * We don't like the text "evilfunction" and "badmethod".
 */
function the_preg_match(WC_Challenge $chall, $text)
{
	if (1 === preg_match('#^.*((?:badmethod)|(?:evilfunction)).*$#s', $text, $matches)) {
		echo GWF_HTML::error($chall->trans('title'), $chall->trans('evil', array('evil_text' => $matches[1])));
		return false;
	} else {
		echo GWF_HTML::message($chall->trans('title'), $chall->trans('lovely'));
		return true;
	}
}

/**
 * However if you pass the method above, we want to have "evilfunction" and "badmethod".
 * Paradox?
 */
function the_strpos(WC_Challenge $chall, $text)
{
	return strpos($text, 'badmethod') !== false && strpos($text, 'evilfunction') !== false;
}

WCChallenge::load(__DIR__);
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		preg_evasion_request($chall);
		return array('handled' => true);
	},
));
