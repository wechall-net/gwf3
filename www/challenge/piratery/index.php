<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		GWF_Javascript::focusElementByID('answer');
		$form = formSolutionboxForm($chall);
		echo '<div id="wc_solutionbox">' . PHP_EOL . $form->templateX(WC_HTML::lang('ft_solution', array($chall->display('chall_title'))), 'rhum.php') . '</div>' . PHP_EOL;
	},
));
