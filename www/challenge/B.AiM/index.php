<?php
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(
    'baim_email' => function() {
        $user = GWF_User::getByName('BAIM');
        return false === $user ? 'baim{at}wechall{dot}net' : $user->displayEMail();
    },
    'gizmore_email' => function() {
        $user = GWF_User::getByName('gizmore');
        return false === $user ? 'gizmore{at}wechall{dot}net' : $user->displayEMail();
    },
    'username' => function() { return GWF_User::getStaticOrGuest()->displayUsername(); },
), array(
    'render_after_intro' => function($translations, $placeholders) {
        $values = array(
            '{download}' => $placeholders['download'],
            '{unlock}' => $placeholders['unlock'],
        );
        $output = GWF_Box::box(strtr($translations['new_info_html'], $values), $translations['title']);
        require_once 'challenge/B.AiM/baim_solve_form.php';
        if (WC_BaimForms::hasPermission()) {
            $output .= GWF_Box::box(strtr($translations['info_unlock'], $values), $translations['form_title']);
        }
        return $output;
    },
));
