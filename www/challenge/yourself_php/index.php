<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		require __DIR__ . '/checkit.php';

        //  Check your injection and fix the hole by silently applying htmlsepcialchars to the vuln input.
		if (phpself_checkit()) {
			$chall->onChallengeSolved(GWF_Session::getUserID());
		}
        #
        # __This is the challenge:
		if (isset($_POST['username'])) {
			echo GWF_Box::box(sprintf("Well done %s, you entered your username. But this is <b>not</b> what you need to do.", htmlspecialchars(Common::getPostString('username'))));
		}
		echo '<div class="box box_c">' . PHP_EOL;
		echo sprintf('<form action="%s" method="post">', $_SERVER['PHP_SELF']) . PHP_EOL;
		echo sprintf('<div>%s</div>', GWF_CSRF::hiddenForm('phpself')) . PHP_EOL;
		echo sprintf('<div>Username:<input type="text" name="username" value="" /></div>') . PHP_EOL;
		echo sprintf('<div><input type="submit" name="deadcode" value="Submit" /></div>') . PHP_EOL;
		echo sprintf('</form>') . PHP_EOL;
		echo '</div>' . PHP_EOL;
        # __End of challenge
	},
));
