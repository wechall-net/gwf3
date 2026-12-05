<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'render' => function($chall, $definition) {
        $hrefMP3 = 'http://mp3.gizmore.org';
        $guesswork = WC_Challenge::getByTitle('Guesswork');
        $hrefGuesswork = '/challenge/guesswork/index.php';

        if ( (false === ($user = GWF_Session::getUser())) ||
             (!WC_ChallSolved::hasSolved($user->getID(), $guesswork->getID())) )
        {
            echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_guesswork', ['url' => $hrefGuesswork]));
        }
        else
        {
            if (false === ($mod_forum = GWF_Module::loadModuleDB('Forum', true, true))) {
                echo GWF_HTML::err('ERR_MODULE_MISSING', 'Forum');
            }
            else {
                $msg1 = $chall->trans('msg_wechall');
                $msg2 = $chall->trans('msg_gizmore', ['url' => $hrefMP3]);
                $user1 = GWF_User::getByName('WeChall');
                $user2 = GWF_User::getByName('Gizmore');
                $posts = array(
                    GWF_ForumPost::fakePost($user1, $chall->trans('msg_title'), $msg1, 0, 0, 0, '20220430023137', true),
                    GWF_ForumPost::fakePost($user2, 'Re: '.$chall->trans('msg_title'), $msg2, 0, 0, 0, '20220430023142', true),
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
        }
    },
));
