<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
$vulnerableCode = 'echo "<a href=\'http://".htmlspecialchars(Common::getPost(\'input\'))."\'>Exploit Me</a>";';
WCChallenge::run(__DIR__, array(
	'vulnerable_code_html' => function() use ($vulnerableCode) {
		return GWF_Message::display('[code=PHP title=htmlspecialchars.php]' . $vulnerableCode . '[/code]');
	},
), array(
	'request' => function($chall) use ($vulnerableCode) {
		if (Common::getPost('cmd') === 'Submit') {
			challHTMLSPECIALSOLVE($chall, Common::getPost('solution'), $vulnerableCode);
		}
		return array('handled' => true);
	},
	'render' => function($chall) use ($vulnerableCode) {
		if (!isset($_POST['exploit'])) {
			$_POST['input'] = '';
		}
		echo GWF_Box::box('<form action="" method="post"><div>'
		   . $chall->trans('input_label')
		   . ' <input type="text" name="input" size="60" value="'
		   . htmlspecialchars(Common::getPost('input', ''), ENT_QUOTES, 'UTF-8')
		   . '" /></div><div><input type="submit" name="exploit" value="'
		   . $chall->trans('exploit_label')
		   . '" /></div></form>', $chall->trans('input_title'));
		$xss = '<a href=\'http://' . htmlspecialchars(Common::getPost('input')) . '\'>' . $chall->trans('click_me') . '</a>';
		echo GWF_Box::box($chall->trans('output_info', array('output_html' => $xss)), $chall->trans('output_title'));
		?>
<div class="box box_c">
<p><?php echo $chall->trans('solve_note'); ?></p>
<form action="" method="post">
<input type="text" name="solution" size="120" value="<?php echo htmlspecialchars($vulnerableCode); ?>" />
<br/>
<input type="submit" name="cmd" value="Submit" />
</form>
</div>
        <?php
		echo '<br/>';
	},
));
