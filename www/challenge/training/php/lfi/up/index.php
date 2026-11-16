<?php
# Change dir to web root to print the website header
require_once dirname(__DIR__, 4) . '/WCChallenge.php';

###############################
### Here is your exploit :) ###
###############################
$code = '$filename = \'pages/\'.(isset($_GET["file"])?$_GET["file"]:"welcome").\'.html\';';
$code_emulate_pnb = '$filename = Common::substrUntil($filename, "\\0");'; # Emulate Poison Null Byte for PHP>=5.3.4
$code2 = 'include $filename;';
### End of exploit ###

WCChallenge::run(dirname(__DIR__), array(
	'code_html' => function() use ($code, $code2) {
		return GWF_Message::display('[PHP]' . $code . PHP_EOL . $code2 . '[/PHP]');
	},
	'run_output_content_html' => function($chall, $placeholders) use ($code, $code2, $code_emulate_pnb) {
		return trainingPhpLfiAfter($chall, $code, $code2, $code_emulate_pnb);
	},
));

# Execute the vulnerable script and show the result.
function trainingPhpLfiAfter($chall, $code, $code2, $code_emulate_pnb)
{
	# Execute the code, using eval.
	GWF_Debug::setDieOnError(false);
	GWF_Debug::setMailOnError(false);
	ob_start();
	eval($code . $code_emulate_pnb); # Eval the first line.

	$output = '<strong>(' . htmlspecialchars($filename) . ')</strong>' . PHP_EOL;
	$output .= '<div>' . PHP_EOL;
	if (lfiIsSafeDir($filename) === true) {
		eval($code2);
	} # Eval the second line, when safe.
	else {
		$output .= GWF_HTML::error('LFI', $chall->trans('err_basedir'), false);
	}
	$output .= ob_get_clean();
	$output .= '</div>' . PHP_EOL;
	GWF_Debug::setMailOnError(true);
	GWF_Debug::setDieOnError(true);
	return $output;
}

# Safety first.
function lfiIsSafeDir($filename)
{
	return in_array(dirname($filename), array('pages', 'pages/../..', 'pages/..'), true);
}
