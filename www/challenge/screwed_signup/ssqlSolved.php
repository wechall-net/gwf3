<?php
function screwed_signupOnChallengeSolved($uname, $password)
{
	$db = gdo_db();
	$uname = $db->escape($uname);
	$query = "DELETE FROM `chall_sql1` WHERE `username`='$uname' AND `access_level`=0";
	$db->queryWrite($query);
	
	if (false === ($chall = WC_Challenge::getByTitle('Screwed Signup')))
	{
		$chall = WC_Challenge::dummyChallenge('Screwed Signup', 7, 'challenge/screwed_signup/index.php', false);
	}

	$chall->onChallengeSolved(GWF_Session::getUserID());
	
	return htmlDisplayMessage($chall->trans('note_solved'));
}
?>