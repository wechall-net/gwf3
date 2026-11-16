<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(
), array(
    'check' => function($answer, $chall) {
        if ($answer === null) {
            return null;
        }
        if (strcasecmp($answer, 'username_password') === 0) {
            $count = GWF_Counter::getCount('WC_BSD_LH_DOLT');
            if (false === GWF_Session::getOrDefault('WC_BSD_LH_DOLT', false)) {
                $count++;
                GWF_Counter::saveCounter('WC_BSD_LH_DOLT', $count);
                GWF_Session::set('WC_BSD_LH_DOLT', '1');
            }
            echo GWF_HTML::message('The Last Hope', $chall->trans('msg_literal'), false);
            echo GWF_HTML::error('The Last Hope', $chall->trans('err_literal', array('count' => $count)), false);
            return null;
        } else {
            return $answer;
        }
    },
));
