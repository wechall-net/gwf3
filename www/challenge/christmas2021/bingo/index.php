<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
require_once __DIR__.'/bingo_solution.php';
WCChallenge::run(__DIR__, array(), array(
    'check' => function($answer, $chall, $definition) {
        if ($answer === null)
        {
            return null;
        }
        return christmas_bingo_solution($chall, $answer, $definition['source_code']);
    },
    'render' => function($chall, $definition) {
        echo '<style type="text/css">td.bingo-answered { background: lime; text-align: center; } td.bingo-failed { background: burlywood; text-align: center; }</style>';
        $files = array_keys($definition['source_code']);
        $answers = GWF_Session::getOrDefault('StOpOvErFlOw', array());
        echo GWF_Box::box($chall->trans('info2'), $chall->trans('title'));
        echo GWF_Box::box(
            'This challenge is in <b>alpha phase</b>. Please submit me a new snippet+solution in private. The language of your own snippet does not matter.',
            'help wanted!'
        );

        $headers = array(array($chall->trans('snip')), array($chall->trans('state')));
        echo GWF_Table::start();
        echo GWF_Table::displayHeaders1($headers);
        foreach ($files as $file)
        {
            $answer = isset($answers[$file]) ? $answers[$file] : '---';
            echo GWF_Table::rowStart();
            echo GWF_Table::column($file);
            echo GWF_Table::column($answer, $answer === '---' ? 'bingo-failed' : 'bingo-answered');
            echo GWF_Table::rowEnd();
        }
        echo GWF_Table::end();
    },
));
