<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';

function noother_says_correct($number)
{
	$one = ord('1');
	$nine = ord('9');
	# Check all the input characters!
	for ($i = 0; $i < strlen($number); $i++)
	{
		# Disallow all the digits!
		$digit = ord($number[$i]);
		if ( ($digit >= $one) && ($digit <= $nine) )
		{
			# Aha, digit not allowed!
			return false;
		}
	}

	# Allow the magic number ...
	return $number == "3735929054";
}

WCChallenge::run(__DIR__, array(), array(
    'check' => function($answer, $chall) {
        if (noother_says_correct(Common::getPostString('number'))) {
            return true;
        }
        return array('response' => GWF_HTML::error('PHP 0818', $chall->trans('err_wrong'), false));
    },
    'render' => function($chall) {
        echo '<div class="box box_c"><form action="php0818.php" method="post" enctype="application/x-www-form-urlencoded">';
        echo '<div>'.$chall->trans('your_magic_number').': <input type="text" name="number" value="" size="10" /></div>';
        echo '<div><input type="submit" name="answer" value="'.$chall->trans('btn_submit').'" /></div>';
        echo '</form></div>';
    },
));
