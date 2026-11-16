<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
require_once __DIR__ . '/somework.and.some.bravery.php';

# CompanyName,FirstNameOfAnyCoworker,NameOfLittleBrother,NameOfRealLove,FavoriteBand
function stalking_check_answer(WC_Challenge $chall, $answer)
{
	$answer = mb_strtolower($answer); // To Lower
	$answer = str_replace(' ', '', $answer); // No Spaces
	$sections = explode(',', $answer);
	$sc = count($sections);
	if ($sc !== 4) {
		return $chall->trans('err_sections', array('count' => $sc));
	}

	list($company, $coworker, $brother, $band) = $sections;

	if (stalking_company($company) && stalking_coworker($coworker) && stalking_brother($brother) && stalking_band($band)) {
		return false;
	} else {
		return $chall->trans('err_wrong');
	}
}

WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall, $answer) {
		if ($answer === null) {
			return null;
		}
		$user = GWF_User::getStaticOrGuest();
		$identity = WC_Challenge::getByTitle('Identity');
		if (false === $identity || !WC_ChallSolved::hasSolved($user->getID(), $identity->getID())) {
			return array('handled' => true);
		}
		return null;
	},
	'solution' => function($chall, $answer) {
		if ($answer === '') {
			return array('continue' => true);
		}
		$user = GWF_User::getStaticOrGuest();

		# Get prerequisite challenge
		if (false === ($identity = WC_Challenge::getByTitle('Identity'))
			|| !WC_ChallSolved::hasSolved($user->getID(), $identity->getID())) {
			return array('continue' => true);
		}
		if (false !== ($error = stalking_check_answer($chall, $answer))) {
			return array('error' => $error);
		}
		return array('solved' => true, 'success' => $chall->trans('msg_correct'));
	},
	'render' => function($chall) {
		# That would be you!
		$user = GWF_User::getStaticOrGuest();

		# Get prerequisite challenge
		if (false === ($identity = WC_Challenge::getByTitle('Identity'))) {
			echo GWF_HTML::err('ERR_GENERAL', array(__FILE__, __LINE__));
		}

		# Did not solve prerequisite yet?
		elseif (!WC_ChallSolved::hasSolved($user->getID(), $identity->getID())) {
			$ida = sprintf('<a href="%s">%s</a>', htmlspecialchars($identity->hrefChallenge()), htmlspecialchars($identity->getName()));
			echo GWF_HTML::error($chall->trans('title'), $chall->trans('err_identity', array('challenge_html' => $ida)));
		} else {
			# That would be me!
			echo GWF_Box::box($chall->trans('info'), $chall->trans('title'));
			formSolutionbox($chall);
		}
	},
));
