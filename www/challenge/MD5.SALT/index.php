<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		md5salt_login($chall);
		return array('handled' => true);
	},
	'render' => function($chall) {
		echo '<div class="box box_c">' . PHP_EOL;
		?>
<div>
    <form action="index.php" method="post">
        <div><?php echo $chall->trans('th_user'); ?>&nbsp;:&nbsp;<input type="text" name="username" value="" /></div>
        <div><?php echo $chall->trans('th_pass'); ?>&nbsp;:&nbsp;<input type="text" name="credents" value="" /></div>
        <div><input type="submit" name="login" value="<?php echo $chall->trans('btn_login'); ?>" /></div>
    </form>
</div>
        <?php
		echo '</div>' . PHP_EOL;
	},
));
