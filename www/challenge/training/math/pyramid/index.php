<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';

function math_pyramid_check(WC_Challenge $chall, $formula, $maxlen, $precision=4)
{
	error_reporting(E_ERROR);
	GWF_Debug::setDieOnError(false);
	GWF_Debug::setMailOnError(false);

	$len = strlen($formula);

	$tests = array(
		'0' => 0,
		'1' => 0.2357,
		'3.14' => 7.2971,
		'10' => 235.7023,
		'100' => 235702.2604,
	);

	$eval = new EvalMath();
	$fa = "f(a) = $formula";
	if (false === $eval->evaluate($fa)) {
		echo GWF_HTML::error('Math Pyramid', $chall->trans('err_formula', array('formula' => $fa)));
		return false;
	}

	GWF_Debug::setDieOnError(true);
	GWF_Debug::setMailOnError(true);

	$back = GWF_HTML::message('Math Pyramid', $chall->trans('msg_formula', array('formula' => $fa)), false);

	$correct = 0;
	foreach ($tests as $a => $result) {
		$result2 = $eval->evaluate("f($a)");
		$result = sprintf('%.0' . $precision . 'f', $result);
		$result2 = sprintf('%.0' . $precision . 'f', $result2);
		if ($result === $result2) {
			$back .= GWF_HTML::message('Math Pyramid', $chall->trans('msg_correct', array('input' => $a, 'calculated' => $result2, 'expected' => $result)), false);
			$correct++;
		} else {
			$back .= GWF_HTML::error('Math Pyramid', $chall->trans('err_wrong', array('input' => $a, 'calculated' => $result2, 'expected' => $result)), false);
		}
	}

	require_once GWF_CORE_PATH . 'module/WeChall/WC_MathChall.php';
	if (($chall->getID() > 0) && ($correct === count($tests))) {
		if (false === WC_MathChall::insertSolution($chall->getID(), GWF_Session::getUserID(), $formula)) {
			$back .= GWF_HTML::err('ERR_DATABASE', array(__FILE__, __LINE__));
		} else {
			$back .= GWF_HTML::message('Math Pyramid', WC_HTML::lang('msg_wmc_sol_inserted', array($len, WC_MathChall::getLimitedHREF($chall, $len))), false);
		}
	}

	if ($len > $maxlen) {
		$back .= GWF_HTML::error('Math Pyramid', $chall->trans('err_too_long', array('length' => $len, 'max_length' => $maxlen)), false);
	}

	echo $back;

	if (($correct === count($tests)) && ($len <= $maxlen)) {
		if ($len < $maxlen) {
			echo GWF_HTML::message('Math Pyramid', $chall->trans('msg_new_record', array('length' => $len, 'max_length' => $maxlen)), false);
			GWF_Settings::setSetting('WC_MATH_PYRAMID', $len);
		}
		$chall->onChallengeSolved(GWF_Session::getUserID());
	}
}

WCChallenge::run(__DIR__, array(
	'solution' => function() { return GWF_Settings::getSetting('WC_MATH_PYRAMID', 1000); },
), array(
	'render' => function($chall) {
		require_once GWF_CORE_PATH . 'inc/3p/EvalMath.php';

		$maxlen = GWF_Settings::getSetting('WC_MATH_PYRAMID', 1000);

		if (WC_ChallSolved::hasSolved(GWF_Session::getUserID(), $chall->getID())) {
			require_once GWF_CORE_PATH . 'module/WeChall/WC_MathChall.php';
			echo GWF_Box::box(WC_HTML::lang('msg_wmc_solved', array($chall->display('chall_title'), WC_MathChall::getLimitedHREF($chall, 0))));
		}

		if ('' !== ($formula = Common::getPostString('formula'))) {
			math_pyramid_check($chall, $formula, $maxlen);
		}
		?>
        <div class="box box_c">
        <form action="index.php" method="post">
        <div><?php echo $chall->trans('th_formula'); ?>: <input type="text" name="formula" value="<?php echo htmlspecialchars($formula, ENT_QUOTES); ?>" /> <input type="submit" name="btn" value="<?php echo $chall->trans('btn_go'); ?>" /></div>
        </form>
        </div>
        <?php
	},
));
