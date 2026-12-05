<?php
require_once dirname(__DIR__).'/WCChallenge.php';
require_once __DIR__.'/secrets.php';
WCChallenge::run(__DIR__, array(), array(
    'render' => function($chall) {
        tablenames_login($chall);
        ?>
<div class="box box_c">
<form action="challenge.php" method="get">
<div><?php echo $chall->trans('username'); ?>: <input type="text" name="username" value="" /></div>
<div><?php echo $chall->trans('password'); ?>: <input type="text" name="password" value="" /></div>
<div><input type="submit" name="login" value="<?php echo $chall->trans('login'); ?>" /></div>
</form>
</div>
        <?php
    },
));
