<?php
require_once dirname(__DIR__) . '/WCChallenge.php';

apache_setenv('no-gzip', 1);
ini_set('zlib.output_compression', 'Off');
while (ob_get_level() > 0) {
	ob_end_clean();
}

WCChallenge::run(__DIR__, array(), array(
	'check' => function($host, $chall) {
		require __DIR__ . '/try.php';
		if (trying($host)) {
			return true;
		}
		echo GWF_HTML::error($chall->trans('title'), $chall->trans('err_wrong'));
		return null;
	},
	'render' => function() {
		if (!isset($_POST['host'])) {
			$ip = $_SERVER['REMOTE_ADDR'];
			$ip = GWF_IP6::isV6($ip) ? "[{$ip}]" : $ip;
			$_POST['host'] = sprintf('http://%s/fib.php?n=', $ip);
		}
	},
));
