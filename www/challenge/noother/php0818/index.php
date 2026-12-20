<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		?>
<div class="box box_c">
	<form action="php0818.php" method="post" enctype="application/x-www-form-urlencoded">
		<div><?php echo $chall->trans('your_magic_number'); ?>: <input type="text" name="number" value="" size="10" /></div>
		<div><input type="submit" name="answer" value="<?php echo $chall->trans('btn_submit'); ?>" /></div>
	</form>
</div>
<?php
	}
));
