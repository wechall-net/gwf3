<?php
chdir('../../../');
require_once 'challenge/gwf_include.php';
// GWF_Website::init(getcwd());
if (false === ($mod_wc = GWF_Module::loadModuleDB('WeChall', true, true)))
{
	die('OOOPS0815!');
}
if (false === ($chall = WC_Challenge::getByTitle("bill for Bill"))) {
	$chall = WC_Challenge::dummyChallenge('bill for Bill', 4, 'challenge/bill_for_bill/index.php', require_once __DIR__ . '/solution.php');
}
?>
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
</head>
<body style="background-color: black; color: #00ff00;">
<?php
echo '<div>' . PHP_EOL;
echo $chall->trans('story_1', array('url' => 'files.zip')) . PHP_EOL;
echo '</div>' . PHP_EOL;
?>

<form name="input" action="check_card.php" method="post">
Credit card info: <input type="text" size="31" maxlength="31" name="cc">
<input type="submit" value="Submit">
</form>

<span style="color: black">hidden hint: Sdfr swri cntjh ea rnjuah ws jawrs fm sdqaa hfllaqams vwyr:
 
Sda lfqrs wmh oqalaqqah vwy fr sn tra qwfmenv swejar. F rtbbars Nodcqwci lnq sdfr cdwjjamba - ets ynt dwua sn hnvmjnwh w ~ 380 KE qwfmenv sweja. 
Sda racnmh vwy fr trfmb rnka eqtsa lnqca wsswci - fs maahr w jns nl COT ets fs'r rnjuaweja. 
Wmh lfmwjjy fl ynt dwua jtci sdaqa wqa rnka nmjfma JK cqwcifmb owbar, kwyea sday cwm cqwci fs lnq ynt. 
 
Fl ynt dwua mns sqfah qwfmenv swejar yas, bfua sdak w sqy :)</span>

</body>
</html>
