<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'path_prefix' => function() {
		$user = GWF_User::getStaticOrGuest();
		$ip = $_SERVER['REMOTE_ADDR'];
		if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
			$ip = '[' . $ip . ']';
		} elseif (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
			$ip = null;
		}
		$port = Common::getPostInt('port', 80);
		return sprintf('http://%s:%d/%s/', $ip, $port, urlencode($user->getVar('user_name')));
	},
), array(
	'check' => function($answer, $chall) {
		$user = GWF_User::getStaticOrGuest();
		$ip = eval_ip($_SERVER['REMOTE_ADDR']);
		$port = (int)$answer;
		$url = sprintf('http://%s:%d/%s/', $ip, $port, urlencode($user->getVar('user_name')));
		return www_rewrite_go($chall, $url);
	},
));

function www_rewrite_go(WC_Challenge $chall, $url)
{
	$n1 = rand(1000000, 1000000000) . rand(1000000, 1000000000);
	$n2 = rand(1000000, 1000000000) . rand(1000000, 1000000000);
	$solution = bcmul($n1, $n2);
	$url .= $n1 . '_mul_' . $n2 . '.html';
	if (false === ($response = GWF_HTTP::getFromURL($url))) {
		echo GWF_HTML::error('WWW Rewrite', $chall->trans('err_file_not_found'));
		return null;
	} elseif ($response !== $solution) {
		echo GWF_HTML::error('WWW Rewrite', $chall->trans('err_wrong', array('response' => $response, 'solution' => $solution, 'response_length' => strlen($response), 'solution_length' => strlen($solution))));
		return null;
	} else {
		return true;
	}
}

function eval_ip($ip)
{
	if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
		return "[$ip]";
	}
	if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
		return $ip;
	}
	return null;
}
