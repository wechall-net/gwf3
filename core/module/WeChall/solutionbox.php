<?php
function formSolutionbox(WC_Challenge $chall, $maxlength=0, array $options=array())
{
	if ($maxlength > 0) {
		$options['maxlength'] = $maxlength;
	}
	$field = isset($options['field']) ? $options['field'] : 'answer';
	GWF_Javascript::focusElementByID($field);

	$form = formSolutionboxForm($chall, $options);
	$titleKey = isset($options['title']) ? $options['title'] : 'ft_solution';
	$title = $titleKey === 'ft_solution'
		? WC_HTML::lang('ft_solution', array($chall->display('chall_title')))
		: $chall->trans($titleKey, array('challenge_title' => $chall->display('chall_title')));

	echo
		'<div id="wc_solutionbox">' . PHP_EOL .
		$form->templateX($title, isset($options['action']) ? $options['action'] : true) .
		'</div>' . PHP_EOL;
}

function formSolutionboxForm(WC_Challenge $chall, array $options=array())
{
	$field = isset($options['field']) ? $options['field'] : 'answer';
	$submit = isset($options['submit_field']) ? $options['submit_field'] : 'solve';
	$answerTitle = isset($options['answer_label']) ? $chall->trans($options['answer_label']) : WC_HTML::lang('th_solution');
	$submitTitle = isset($options['submit_label']) ? $chall->trans($options['submit_label']) : WC_HTML::lang('btn_solve');
	$answerType = isset($options['validate_answer']) && !$options['validate_answer']
		? GWF_Form::STRING_NO_CHECK : GWF_Form::STRING;
	if (isset($options['type']) && $options['type'] === 'textarea') {
		$answerType = $answerType === GWF_Form::STRING_NO_CHECK ? GWF_Form::TEXTAREA_NO_CHECK : GWF_Form::TEXTAREA;
	}
	$value = isset($options['value']) ? $options['value'] : '';
	$data = array(
		$field => array($answerType, $value, $answerTitle, '', isset($options['maxlength']) ? $options['maxlength'] : 0),
		$submit => array(GWF_Form::SUBMIT, $submitTitle),
	);
	$method = isset($options['method']) && strtolower($options['method']) === 'get'
		? GWF_Form::METHOD_GET : GWF_Form::METHOD_POST;
	$csrf = array_key_exists('csrf', $options) && $options['csrf'] === false
		? GWF_Form::CSRF_OFF : GWF_Form::CSRF_STRONG;
	return new GWF_Form($chall, $data, $method, $csrf);
}

function formSolutionboxValidate(WC_Challenge $chall, array $options=array())
{
	$form = formSolutionboxForm($chall, $options);
	if (false !== ($error = $form->validate(Module_WeChall::instance()))) {
		return $error;
	}
	return false;
}
?>
