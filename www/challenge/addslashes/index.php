<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
require_once __DIR__ . '/addslashes.include';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		# Mission

		if (false !== Common::getGet('login')) {
			if (true === asvsmysql_login(Common::getGet('username'), Common::getGet('password'))) {
				$chall->onChallengeSolved(GWF_Session::getUserID());
			}
		}

		?>
<div class="box box_c">

<h2>欢迎登录页面</h2>
<h3>请登录</h3>
<?php
		echo '<form action="index.php" method="get">';
		echo '<div>用户名: <input type="text" name="username" value="" /></div>';
		echo '<div>密码: <input type="password" name="password" value="" /></div>';
		echo '<div><input type="submit" name="login" value="注册" /></div>';
		echo '</form>';
		echo '<hr/>';
		echo '</div>';
	},
));
