<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'run_output_content_html' => function($chall, $placeholders) {
		$which = Common::getGetString('which', '');
		if (strpos($which, '/') !== false) {
			return GWF_HTML::error('PHP 0817', $chall->trans('err_security'));
		}
		GWF_Debug::setMailOnError(false);
		ob_start();
		require __DIR__ . '/php0817.include';
		$output = ob_get_clean();
		GWF_Debug::setMailOnError(true);
		return $output;
	},
));
