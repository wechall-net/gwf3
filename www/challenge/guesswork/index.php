<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/secrets.php';
ob_start();
WCChallenge::run(__DIR__, array(), array(
	'request' => function($chall) {
		if (false !== ($pwd = Common::getPost('wcpwd'))) {
			guessPWD($chall, $pwd);
		}
		ob_end_flush();
		return array('handled' => true);
	},
	'render' => function($chall) {
		if (false === ($mod_forum = GWF_Module::loadModuleDB('Forum', true, true))) {
			echo GWF_HTML::err('ERR_MODULE_MISSING', 'Forum');
		} else {
			// The forum renderer, rather than WCChallenge, decodes these BBCode messages.
			$msg1 = $chall->trans('msg_wechall');
			$msg2 = $chall->trans('msg_gizmore');
			$user1 = GWF_User::getByName('WeChall');
			$user2 = GWF_User::getByName('Gizmore');
			$posts = array(
				GWF_ForumPost::fakePost($user1, $chall->trans('msg_title'), $msg1, 0, 0, 0, '20090531133600', true),
				GWF_ForumPost::fakePost($user2, 'Re: ' . $chall->trans('msg_title'), $msg2, 0, 0, 0, '20090531133700', true),
			);
			$tVars = array(
				'thread' => GWF_ForumThread::fakeThread($user1, $chall->trans('msg_title')),
				'posts' => $posts,
				'pagemenu' => '',
				'actions' => false,
				'title' => false,
				'reply' => true,
				'nav' => false,
				'can_vote' => false,
				'can_thank' => false,
				'term' => '',
			);
			$mod_forum->onLoadLanguage();
			echo GWF_Box::box($mod_forum->templatePHP('show_thread.php', $tVars));
		}
		?>
<div class="box box_c">
<form method="post"><?php echo GWF_CSRF::hiddenForm(''); ?>
<div>Username:&nbsp;<i>WeChall</i></div>
<div>Password:<input type="text" name="wcpwd" value="" /></div>
<div><input type="submit" name="cmd" value="Cr4C|)&lt;" /></div>
</form>
</div>
        <?php
	},
));
