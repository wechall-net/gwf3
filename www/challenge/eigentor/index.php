<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'check' => function($answer, $chall) {
		$url = "https://es-land.net/torchallenge;trytoken.json?token=" . $answer;
		$result = GWF_HTTP::getFromURL($url);
		$response = json_decode($result, true);
		if (!isset($response['status'])) {
			echo GWF_HTML::error('Eigentor', $response[0]);
		} else {
			switch ($response['status']) {
				case 0:
					echo GWF_HTML::error('Eigentor', $chall->trans('err_wrong'));
					break;
				case 1:
					return true;
				case 2:
					echo GWF_HTML::error('Eigentor', $chall->trans('err_used'));
					break;
			}
		}
	},
));
