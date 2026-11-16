<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		if (isset($_POST['CheckAPI'])) {
			$user = GWF_User::getStaticOrGuest();
			$url = 'https://irc.wechall.net/duck_hunt/level.php?username=' . rawurlencode($user->displayUsername());
			$response = GWF_HTTP::getFromURL($url);
			$json = json_decode($response, true);
			if ($json['level'] >= 5) {
				return true;
			} else {
				printf('<div class=gwf_box><pre>API Result From %s:\n%s</pre></div>\n', htmlspecialchars($url), htmlspecialchars($response));
			}
			return array('handled' => true);
		}
		return null;
	},
));
