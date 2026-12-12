<?php

/* FORMAT_RULE=... php-cs-fixer fix */

$rules = [
    'line_ending' => true,
    'indentation_type' => true,
    'statement_indentation' => true,
    'array_indentation' => true,
    'control_structure_braces' => true,
    # would be nice to have these but we have a lot of visually aranged one-liner methods in GWF classes
    # 'no_multiple_statements_per_line' => true,
    # 'braces_position' => [
    #     'classes_opening_brace' => 'next_line_unless_newline_at_signature_end',
    #     'functions_opening_brace' => 'next_line_unless_newline_at_signature_end',
    #     'control_structures_opening_brace' => 'same_line',
    #     'anonymous_classes_opening_brace' => 'same_line',
    #     'anonymous_functions_opening_brace' => 'same_line',
    # ],
    'control_structure_continuation_position' => [
        'position' => 'same_line',
    ],
    'concat_space' => [
        'spacing' => 'one',
    ],
    'no_spaces_around_offset' => true,
    'spaces_inside_parentheses' => [
        'space' => 'none',
    ],
    'object_operator_without_whitespace' => true,
    'cast_spaces' => [
        'space' => 'none',
    ],

    'elseif' => true,
    'lowercase_keywords' => true,
    'lowercase_cast' => true,
    # preserves our false/true lowercase. but this changes NULL to null.
    # 'constant_case' => [
    #     'case' => 'lower',
    # ],
    'array_syntax' => [
        'syntax' => 'long',
    ],

    'line_ending' => true,
    'no_extra_blank_lines' => [
        'tokens' => [
            'extra',
            'curly_brace_block',
            'parenthesis_brace_block',
            'square_brace_block',
        ],
    ],
    'no_trailing_whitespace' => true,
    'no_whitespace_in_blank_line' => true,
    'single_blank_line_at_eof' => true,
    'whitespace_after_comma_in_array' => true,
    'binary_operator_spaces' => [
        'default' => 'single_space',
        # it can't let function parameters untouched...
        'operators' => [
            '=' => null,
        ],
    ],
    'space_after_semicolon' => [
        'remove_in_empty_for_expressions' => true,
    ],
];

$formatRules = getenv('FORMAT_RULE');

if ($formatRules !== false && $formatRules !== '') {
    $selectedRules = [];

    foreach (explode(',', $formatRules) as $rule) {
        $rule = trim($rule);

        if (!array_key_exists($rule, $rules)) {
            throw new RuntimeException("Unknown rule: $rule");
        }

        $selectedRules[$rule] = $rules[$rule];
    }

    $rules = $selectedRules;
}

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->exclude([
        'vendor',
        'core/inc/3p',
        'core/inc/smartyplugins',
    ]);

return (new PhpCsFixer\Config())
    ->setFinder($finder)
    ->setRiskyAllowed(false)
    ->setUsingCache(false)
    ->setLineEnding("\n")
    ->setIndent("\t")
    ->setRules($rules);
