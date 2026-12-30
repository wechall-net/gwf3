<?php

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

use Symfony\Component\Yaml\Yaml;
require_once __DIR__ . '/WCChallengeSource.php';

function html_escape($text) {
	return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

final class WCChallengeSafeHTML
{
	private $value;
	private $allowImageMacros;

	public function __construct($value, $allowImageMacros = false)
	{
		$this->value = (string)$value;
		$this->allowImageMacros = $allowImageMacros;
	}

	public function value()
	{
		return $this->value;
	}

	public function allowsImageMacros()
	{
		return $this->allowImageMacros;
	}
}

final class WCChallenge
{
	public static $definition = null;
	public static $cryptoSolution = null;
	public static $checkOutput = '';
	public static $beforeHeader = null;
	private static $instance = null;
	private $challengeDir = null;
	private $challengePath = null;
	private $chall = null;
	private $websiteRuntime = null;
	private $stopped = false;
	private $callbacks = array();
	private $placeholders = array();
	private $placeholderFactory = null;
	private $translations = array();
	private $cryptoCheck = null;
	private $cryptoSeed = null;
	private $deferCheckOutput = false;
	private $sourceRequest = null;
	private $sourcePath = false;

	private static $constantPlaceholders = array(
		'GWF_WEB_ROOT',
	);
	private static $definitionCache = array();
	private static $translationCache = array();
	private static $userPlaceholderCache = array();
	private static $sitePlaceholderCache = array();

	private function __construct()
	{
	}

	private function resetContext()
	{
		$this->challengeDir = null;
		$this->challengePath = null;
		$this->chall = null;
		$this->stopped = false;
		$this->callbacks = array();
		$this->placeholders = array();
		$this->placeholderFactory = null;
		$this->translations = array();
		$this->cryptoCheck = null;
		$this->cryptoSeed = null;
		$this->deferCheckOutput = false;
		$this->sourceRequest = null;
		$this->sourcePath = false;
		self::$cryptoSolution = null;
	}

	private static function instance()
	{
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public static function get()
	{
		$instance = self::instance();
		if ($instance->chall === null) {
			throw new RuntimeException('WCChallenge::get() called before WCChallenge::load()');
		}
		return $instance->chall;
	}

	public static function load($challengeDir)
	{
		return self::instance()->loadChallenge($challengeDir);
	}

	private function loadChallenge($challengeDir)
	{
		$canonicalDir = realpath($challengeDir);
		if ($this->challengeDir === $canonicalDir && $this->challengeDir !== null) {
			return $this->chall === null ? false : $this->chall;
		}

		self::$definition = null;
		self::$cryptoSolution = null;
		self::$checkOutput = '';
		// $this->resetContext();
		[$definition, $this->challengePath] = $this->loadDefinitionContext($canonicalDir);
		$this->challengeDir = $canonicalDir;
		self::$definition = $definition;
		if (!$this->resolveSourceRequest()) {
			$this->stopped = true;
			return false;
		}

		require_once 'challenge/html_head.php';
		if (isset($gwf)) {
			// we need to keep a reference until the end so that the session is commited at the end.
			// otherwise many challenges break e.g. the XSRF check
			$this->websiteRuntime = $gwf;
		}
		$this->chall = $this->initializeChallenge();
		self::$cryptoSolution = null;
		return $this->chall;
	}

	public static function install($challengeDir, $beforeChallengeInstall = null)
	{
		[$definition, $challengePath] = self::instance()->loadDefinitionContext($challengeDir);

		require_once 'challenge/html_head.php';

		if (!GWF_User::isAdminS()) {
			return htmlSendToLogin('Better be admin!');
		}

		$callbackSolution = null;
		if ($beforeChallengeInstall !== null) {
			if (!is_callable($beforeChallengeInstall)) {
				throw new InvalidArgumentException('Install callback is not callable');
			}
			$callbackSolution = call_user_func($beforeChallengeInstall);
			if (is_array($callbackSolution) && !empty($callbackSolution['skip_install'])) {
				require_once 'challenge/html_foot.php';
				return;
			}
		}

		$solution = $definition['solution'] === false
			|| (is_array($definition['solution']) && isset($definition['solution']['type']) && $definition['solution']['type'] === 'callback')
			? false : self::readSolution($definition['solution'], $challengeDir);
		if ($callbackSolution !== null) {
			$solution = is_array($callbackSolution) && array_key_exists('solution', $callbackSolution) ? $callbackSolution['solution'] : $callbackSolution;
		}
		$options = self::solutionOptions($definition['solution']);
		if (is_array($callbackSolution) && isset($callbackSolution['options'])) {
			$options = $callbackSolution['options'];
		}
		self::$definition = $definition;
		self::$cryptoSolution = null;
		WC_Challenge::installChallenge(
			$definition['title'],
			$solution,
			$definition['score'],
			isset($definition['url']) ? $definition['url'] : 'challenge/' . $challengePath . '/index.php',
			implode(',', $definition['creators']),
			implode(',', $definition['tags']),
			true,
			$options
		);
		require_once 'challenge/html_foot.php';
	}

	public static function run($challengeDir, $placeholders = array(), array $callbacks = array(), array $viewOptions = array())
	{
		self::instance()->configureAndRun($challengeDir, $placeholders, $callbacks, $viewOptions);
	}

	public static function runBefore() {
		if (self::$beforeHeader !== null) {
			call_user_func(self::$beforeHeader, self::instance()->chall);
		}
	}

	private function configureAndRun($challengeDir, $placeholders, array $callbacks, array $viewOptions)
	{
		$placeholderFactory = null;
		if (!is_array($placeholders)) {
			if (!is_callable($placeholders)) {
				throw new InvalidArgumentException('Placeholders must be a mapping or a placeholder factory');
			}
			$placeholderFactory = $placeholders;
			$placeholders = array();
		}
		$this->callbacks = $callbacks;
		$this->placeholderFactory = $placeholderFactory;
		$this->placeholders = $placeholders;

		if (isset($callbacks['before_header'])) {
			self::$beforeHeader = $callbacks['before_header'];
		}

		if ($this->challengeDir !== realpath($challengeDir)) {
			if ($this->loadChallenge($challengeDir) === false) {
				return;
			}
		}
		if ($this->stopped) {
			return;
		}

		$this->applyViewOptions($viewOptions);
		$runOptions = $this->validateRunOptions();
		$this->placeholders = $this->buildPlaceholders();
		$this->cryptoCheck = $runOptions['cryptoCheck'];
		$this->deferCheckOutput = $runOptions['deferCheckOutput'];
		self::$checkOutput = '';
		$this->runLoadedChallenge();
	}

	private function loadDefinitionContext($challengeDir)
	{
		$definition = self::loadDefinition($challengeDir);
		$wwwDir = dirname(__DIR__);
		$challengePath = self::challengePath($challengeDir, $wwwDir);

		chdir($wwwDir);
		define('GWF_PAGE_TITLE', $definition['title']);
		return array($definition, $challengePath);
	}

	private static function loadDefinition($challengeDir)
	{
		$file = $challengeDir . '/challenge.yaml';
		if (!is_file($file)) {
			throw new RuntimeException('Missing challenge.yaml');
		}
		$cacheKey = realpath($file);
		if (isset(self::$definitionCache[$cacheKey])) {
			return self::$definitionCache[$cacheKey];
		}
		$autoload = dirname(dirname(__DIR__)) . '/vendor/autoload.php';
		if (!is_file($autoload)) {
			throw new RuntimeException('Composer dependencies are not installed');
		}
		require_once $autoload;
		$definition = Yaml::parseFile($file);
		$definition += array('creators' => array(), 'tags' => array());
		self::$definitionCache[$cacheKey] = $definition;
		return self::$definitionCache[$cacheKey];
	}

	private static function challengePath($challengeDir, $wwwDir)
	{
		$root = realpath($wwwDir . '/challenge');
		return str_replace('\\', '/', substr(realpath($challengeDir), strlen($root) + 1));
	}

	private function applyViewOptions(array $viewOptions)
	{
		$allowed = array('info_box', 'source_buttons', 'source_box', 'solution_box', 'copyright_footer', 'warchall_ads');
		foreach ($viewOptions as $option => $enabled) {
			if (!in_array($option, $allowed, true) || !is_bool($enabled)) {
				throw new InvalidArgumentException('Invalid WCChallenge view option: ' . $option);
			}
			self::$definition[$option] = $enabled;
		}
	}

	private function validateRunOptions()
	{
		$definition = self::$definition;
		$callbacks = $this->callbacks;
		$cryptoCheck = self::cryptoCheckOptions($definition);
		$formOptions = self::solutionFormOptions($definition);
		if ($formOptions['method'] === 'get' && $formOptions['csrf']) {
			throw new InvalidArgumentException('GET solution forms must disable CSRF token handling');
		}
		$checkOutput = isset($definition['check_output']) ? $definition['check_output'] : 'before_info';
		if (!in_array($checkOutput, array('before_info', 'render'), true)) {
			throw new InvalidArgumentException('check_output must be before_info or render');
		}
		$deferCheckOutput = $checkOutput === 'render';
		$callbackSolution = is_array($definition['solution'])
			&& isset($definition['solution']['type'])
			&& $definition['solution']['type'] === 'callback';
		if ($callbackSolution) {
			if (!isset($callbacks['solution']) || !is_callable($callbacks['solution'])) {
				throw new InvalidArgumentException('solution.type callback requires a solution callback');
			}
			if (isset($callbacks['check'])) {
				throw new InvalidArgumentException('solution.type callback cannot be combined with a check callback');
			}
		}
		if ($cryptoCheck !== null && isset($callbacks['check'])) {
			throw new InvalidArgumentException('crypto_check cannot be combined with a check callback');
		}
		if (isset($callbacks['crypto_seed']) && !is_callable($callbacks['crypto_seed'])) {
			throw new InvalidArgumentException('crypto_seed callback must be callable');
		}
		return array('cryptoCheck' => $cryptoCheck, 'deferCheckOutput' => $deferCheckOutput);
	}

	private static function solutionFormOptions(array $definition)
	{
		$options = isset($definition['solution_form']) ? $definition['solution_form'] : array();
		if (!is_array($options)) {
			throw new InvalidArgumentException('solution_form must be a mapping');
		}
		$options += array(
			'method' => 'post',
			'field' => 'answer',
			'submit_field' => 'solve',
			'type' => 'text',
			'csrf' => true,
			'validate_answer' => true,
		);
		if (!in_array($options['method'], array('post', 'get'), true)
			|| !is_string($options['field']) || $options['field'] === ''
			|| !is_string($options['submit_field']) || $options['submit_field'] === ''
			|| !in_array($options['type'], array('text', 'textarea'), true)
			|| !is_bool($options['csrf'])
			|| !is_bool($options['validate_answer'])
			|| (isset($options['value']) && !is_scalar($options['value']))) {
			throw new InvalidArgumentException('Invalid solution_form options');
		}
		return $options;
	}

	private static function cryptoCheckOptions(array $definition)
	{
		if (!array_key_exists('crypto_check', $definition)) {
			return null;
		}
		$defaults = array(
			'letters_only' => false,
			'lowercase' => false,
			'uppercase_answer' => false,
			'length' => 12,
			'salt' => null,
		);
		$options = array_merge($defaults, $definition['crypto_check']);
		return $options;
	}

	private function buildPlaceholders()
	{
		$definition = self::$definition;
		return array_merge(
			array(
				'GWF_WEB_ROOT' => function() { return GWF_WEB_ROOT; },
				'username' => function() {
					$user = GWF_User::getStaticOrGuest();
					return $user->isGuest() ? 'hacker' : $user->getVar('user_name');
				},
			),
			isset($definition['placeholders']) && is_array($definition['placeholders']) ? $definition['placeholders'] : array(),
			$this->placeholders
		);
	}

	private function runLoadedChallenge()
	{
		if (!$this->prepareChallengeHeader()) {
			return;
		}
		$this->prepareCryptoSolution();
		$this->renderChallengePage();
	}

	private function resolveSourceRequest()
	{
		$sourceContext = WCChallengeSource::resolveRequest(self::$definition, $this->challengeDir);
		if ($sourceContext === false) {
			return false;
		}
		$this->sourceRequest = $sourceContext['sourceRequest'];
		$this->sourcePath = $sourceContext['sourcePath'];
		return true;
	}

	private function initializeChallenge()
	{
		$definition = self::$definition;
		$challengePath = $this->challengePath;
		require_once GWF_CORE_PATH . 'module/WeChall/solutionbox.php';
		$chall = WC_Challenge::getByTitle($definition['title']);
		if (false === $chall) {
			$chall = WC_Challenge::dummyChallenge(
				$definition['title'], $definition['score'],
				isset($definition['url']) ? $definition['url'] : 'challenge/' . $challengePath . '/index.php',
				false, self::solutionOptions($definition['solution']), $definition['creators'], $definition['tags']
			);
		}
		return $chall;
	}

	private function prepareChallengeHeader()
	{
		$this->translations = self::translations(self::$definition, $this->challengeDir);
		$this->placeholders = self::normalizeHTMLPlaceholders($this->placeholders);
		if ($this->placeholderFactory !== null) {
			$generatedPlaceholders = call_user_func($this->placeholderFactory, $this->chall, $this->placeholders);
			if (!is_array($generatedPlaceholders)) {
				throw new InvalidArgumentException('Placeholder factory must return a mapping');
			}
			$this->placeholders = array_merge($this->placeholders, $generatedPlaceholders);
		}
		$this->placeholders = self::normalizeHTMLPlaceholders($this->placeholders);
		$this->placeholders = self::expandStaticPlaceholderTranslations($this->placeholders, $this->translations);
		$this->chall->showHeader();
		if (isset(self::$definition['warning'])) {
			echo self::$definition['warning'];
		}
		return true;
	}

	private function prepareCryptoSolution()
	{
		$this->cryptoSeed = null;
		self::$cryptoSolution = null;
		if ($this->cryptoCheck === null) {
			return;
		}
		require_once GWF_CORE_PATH . 'module/WeChall/WC_CryptoChall.php';
		$this->cryptoSeed = isset($this->callbacks['crypto_seed'])
			? call_user_func($this->callbacks['crypto_seed'], $this->chall)
			: self::readSolution(self::$definition['solution'], $this->challengeDir);
		if (!is_scalar($this->cryptoSeed)) {
			throw new RuntimeException('Crypto seed must be scalar');
		}
		$this->cryptoSeed = (string)$this->cryptoSeed;
		self::$cryptoSolution = WC_CryptoChall::generateSolution(
			$this->cryptoSeed, $this->cryptoCheck['letters_only'], $this->cryptoCheck['lowercase'],
			$this->cryptoCheck['length'], $this->cryptoCheck['salt']
		);
		$this->placeholders['crypto_solution'] = self::$cryptoSolution;
	}

	private function renderChallengePage()
	{
		$this->checkRequestOutput();
		$this->renderIntro();
		$this->renderCallback();
		$this->renderFooter();
	}

	private function checkRequestOutput()
	{
		if (!$this->deferCheckOutput) {
			$this->checkRequest();
			return;
		}
		$bufferLevel = ob_get_level();
		ob_start();
		try {
			$this->checkRequest();
			self::$checkOutput = ob_get_contents();
		} finally {
			while (ob_get_level() > $bufferLevel) {
				ob_end_clean();
			}
		}
	}

	private function checkRequest()
	{
		$chall = $this->chall;
		$definition = self::$definition;
		$callbacks = $this->callbacks;
		$cryptoCheck = $this->cryptoCheck;
		$requestHandled = false;
		$formValidated = false;
		$autoCheck = !isset($definition['auto_check']) || $definition['auto_check'];
		// null means no usable answer field; an empty submitted answer remains ''.
		$formOptions = self::solutionFormOptions($definition);
		$input = $formOptions['method'] === 'get' ? $_GET : $_POST;
		$answer = isset($input[$formOptions['field']]) && is_string($input[$formOptions['field']])
			? $input[$formOptions['field']] : null;
		$hasSubmission = isset($input[$formOptions['field']]) || isset($input[$formOptions['submit_field']]);
		if (!$hasSubmission && $formOptions['method'] === 'post') {
			$hasSubmission = isset($_POST['answer']) || isset($_POST['submit']) || isset($_POST['solve']) || isset($_POST['try']) || isset($_POST['go']);
		}
		if ($formOptions['method'] === 'get' && $hasSubmission && $answer === null) {
			$answer = '';
		}
		if (isset($callbacks['request'])) {
			if ($hasSubmission && isset($definition['solution_form']) && !empty($formOptions['csrf'])
				&& (!isset($definition['solution_box']) || $definition['solution_box'])) {
				if (false !== ($formError = formSolutionboxValidate($chall, $formOptions))) {
					echo $formError;
					return;
				}
				$formValidated = true;
			}
			$result = call_user_func($callbacks['request'], $chall, $answer);
			if ($result !== null) {
				$this->displayCheckResult($result);
				$requestHandled = true;
			}
		}
		$callbackSolution = is_array($definition['solution'])
			&& isset($definition['solution']['type'])
			&& $definition['solution']['type'] === 'callback';
		if ($hasSubmission && !$requestHandled && ($autoCheck || isset($callbacks['check']) || $cryptoCheck !== null || $callbackSolution)) {
			$this->checkSubmittedAnswer($answer, $formValidated);
		}
	}

	private function checkSubmittedAnswer($answer, $formValidated = false)
	{
		$chall = $this->chall;
		$definition = self::$definition;
		$callbacks = $this->callbacks;
		$challengeDir = $this->challengeDir;
		$cryptoCheck = $this->cryptoCheck;
		$formOptions = self::solutionFormOptions($definition);
		$answer = $formOptions['method'] === 'get' ? ($answer === null ? '' : $answer) : $answer;
		$callbackSolution = is_array($definition['solution'])
			&& isset($definition['solution']['type'])
			&& $definition['solution']['type'] === 'callback';
		if ($answer !== null && isset($callbacks['check']) && !$formValidated
			&& isset($definition['solution_form']) && !empty($formOptions['csrf'])
			&& (!isset($definition['solution_box']) || $definition['solution_box'])
			&& false !== ($formError = formSolutionboxValidate($chall, $formOptions))) {
			echo $formError;
			return;
		}
		if ($answer !== null && isset($callbacks['before_check'])) {
			$processedAnswer = call_user_func($callbacks['before_check'], $answer, $chall, $definition);
			if ($processedAnswer === null) {
				$processedAnswer = $answer;
			}
			if (!is_string($processedAnswer)) {
				throw new InvalidArgumentException('before_check callback must return a string or null');
			}
			$answer = $processedAnswer;
		}
		if (isset($callbacks['check'])) {
			if ($answer !== null) {
				$result = call_user_func($callbacks['check'], $answer, $chall, $definition);
				if (is_string($result)) {
					throw new InvalidArgumentException('check callback must return a check result, not a transformed answer');
				}
				if ($result !== null) {
					$this->displayCheckResult($result);
				}
			}
			return;
		}
		if ($cryptoCheck !== null) {
			if ($answer !== null) {
				if ($cryptoCheck['uppercase_answer']) {
					$answer = strtoupper($answer);
				}
				WC_CryptoChall::checkSolution($chall, $this->cryptoSeed, $cryptoCheck['letters_only'], $cryptoCheck['lowercase'], $cryptoCheck['length'], $cryptoCheck['salt'], $answer, self::$cryptoSolution);
			}
			return;
		}
		if ($callbackSolution && $answer !== null) {
			$caseSensitive = array_key_exists('case_sensitive', $definition['solution'])
				? $definition['solution']['case_sensitive'] : null;
			$chall->onCheckSolution($answer, $callbacks['solution'], $caseSensitive);
			return;
		}
		if ($definition['solution'] === false && !isset($callbacks['render']) && (!isset($definition['solution_box']) || $definition['solution_box'])) {
			$chall->onCheckSolution($formOptions['method'] === 'get' ? $answer : true);
			return;
		}
		if ((string)$chall->getID() === '0' && is_array($definition['solution'])) {
			$dummySolution = self::readSolution($definition['solution'], $challengeDir);
			$caseInsensitive = isset($definition['solution']['case_sensitive']) && !$definition['solution']['case_sensitive'];
			$chall->setSolution($dummySolution, $caseInsensitive);
		}
		if (is_array($definition['solution']) && isset($definition['solution']['type']) && $definition['solution']['type'] === 'hash') {
			$algorithm = isset($definition['solution']['algorithm']) ? $definition['solution']['algorithm'] : 'md5';
			if (!in_array($algorithm, hash_algos(), true)) {
				throw new RuntimeException('Unknown hash algorithm: ' . $algorithm);
			}
			$answer = hash($algorithm, $answer);
			$expectedHash = self::readSolution($definition['solution'], $challengeDir);
			$answer = strtoupper((string)$expectedHash) === (string)$expectedHash ? strtoupper($answer) : strtolower($answer);
		}
		$chall->onCheckSolution($answer);
	}

	private function displayCheckResult($result)
	{
		$chall = $this->chall;
		if (is_array($result) && !empty($result['handled'])) {
			return;
		}
		if ($result === true || (is_array($result) && !empty($result['solved']))) {
			$chall->onChallengeSolved(GWF_Session::getUserID());
			return;
		}
		if (is_array($result) && isset($result['error'])) {
			echo GWF_HTML::error(self::$definition['title'], $result['error']);
		} elseif ($result === false || $result === array()) {
			echo WC_HTML::error('err_wrong');
		}
	}

	private function renderIntro()
	{
		$definition = self::$definition;
		$challengeDir = $this->challengeDir;
		$translations = $this->translations;
		$placeholders = $this->placeholders;
		$imageOptions = isset($definition['placeholders']) && is_array($definition['placeholders']) ? $definition['placeholders'] : array();
		$info = self::text($translations, 'info', $challengeDir, $placeholders, $translations, $imageOptions, true);
		$translatedTitle = self::translatedText($translations, 'title', $challengeDir, $placeholders, $translations, $imageOptions, true);
		$boxTitle = $translatedTitle !== null
			? $translatedTitle
			: $definition['title'];
		$subtitle = self::translatedText($translations, 'subtitle', $challengeDir, $placeholders, $translations, $imageOptions, true);
		if ($subtitle !== null) {
			$boxTitle .= ' - ' . $subtitle;
		}
		if (!isset($definition['info_box']) || $definition['info_box']) {
			echo GWF_Box::box($info, $boxTitle);
		}
		if (!isset($definition['source_box']) || $definition['source_box']) {
			echo WCChallengeSource::sourceButtons($definition, $this->challengePath, $this->sourceRequest, $this->sourcePath);
		}
		$boxes = isset($definition['boxes']) && is_array($definition['boxes']) ? $definition['boxes'] : array();
		foreach ($boxes as $name) {
			$this->renderCustomBox($name);
		}
		$creditsTitle = self::translatedText($translations, 'credits_title', $challengeDir, $placeholders, $translations, $imageOptions, true);
		$creditsTitle = $creditsTitle !== null
			? $creditsTitle
			: 'Credits';
		$credits = self::translatedText($translations, 'credits', $challengeDir, $placeholders, $translations, $imageOptions, true);
		$credits = $credits !== null
			? $credits
			: '';
		self::renderBox($credits, $creditsTitle);
	}

	private function renderCustomBox($name)
	{
		$definition = self::$definition;
		$challengeDir = $this->challengeDir;
		$translations = $this->translations;
		$placeholders = $this->placeholders;
		$imageOptions = isset($definition['placeholders']) && is_array($definition['placeholders']) ? $definition['placeholders'] : array();
		$contentKey = $name . '_content';
		$title = self::translatedText($translations, $name . '_title', $challengeDir, $placeholders, $translations, $imageOptions, true);
		if ($title === null) {
			$title = self::translatedText($translations, 'title', $challengeDir, $placeholders, $translations, $imageOptions, true);
		}
		if ($title === null) {
			$title = '';
		}
		$content = array_key_exists($contentKey, $placeholders)
			? self::replacePlaceholders('{' . $contentKey . '}', $placeholders, $translations, $imageOptions, true)
			: self::translatedText($translations, $contentKey, $challengeDir, $placeholders, $translations, $imageOptions, true);
		if ($content !== null && $content !== '') {
			self::renderBox($content, $title);
		}
	}

	private static function translatedText(
		array $translations,
		$key,
		$challengeDir,
		array $placeholders,
		array $context = array(),
		array $imageOptions = array(),
		$expandImageMacros = false
	)
	{
		if (self::translationKey($translations, $key) === null) {
			return null;
		}
		return self::text($translations, $key, $challengeDir, $placeholders, $context, $imageOptions, $expandImageMacros);
	}

	private static function translationKey(array $translations, $key)
	{
		if (isset($translations[$key . '_html'])) {
			return $key . '_html';
		}
		return isset($translations[$key]) ? $key : null;
	}

	private static function renderBox($content, $title)
	{
		if ($content !== '') {
			echo GWF_Box::box($content, $title);
		}
	}

	private function renderCallback()
	{
		$chall = $this->chall;
		$callbacks = $this->callbacks;
		echo self::$checkOutput;
		if (!isset($callbacks['render'])) {
			return;
		}
		$renderArgs = array($chall);
		$rendered = call_user_func_array($callbacks['render'], $renderArgs);
		if ($rendered !== null) {
			echo $rendered;
		}
	}

	private function renderFooter()
	{
		$chall = $this->chall;
		$definition = self::$definition;
		if (isset($definition['warning'])) {
			echo $definition['warning'];
		}
		$maxlength = isset($definition['input_maxlength']) ? $definition['input_maxlength'] : 0;
		if (!isset($definition['solution_box']) || $definition['solution_box']) {
			formSolutionbox($chall, $maxlength, self::solutionFormOptions($definition));
		}
		if (!empty($definition['warchall_ads'])) {
			require 'challenge/warchall/ads.php';
		}
		if (!isset($definition['copyright_footer']) || $definition['copyright_footer']) {
			echo $chall->copyrightFooter();
		}
		require_once 'challenge/html_foot.php';
	}

	public static function sourceCode($file, $language = 'php', $title = null)
	{
		return WCChallengeSource::sourceCode($file, $language, $title);
	}

	public static function redirectToIndex()
	{
		WCChallengeSource::redirectToIndex();
	}

	public static function showSource($file)
	{
		WCChallengeSource::showSource($file);
	}

	public static function trans($challenge, $key, array $placeholders = array(), $expandImageMacros = false)
	{
		if (!is_bool($expandImageMacros)) {
			throw new InvalidArgumentException('trans macro expansion flag must be boolean');
		}
		return self::translate($challenge, $key, $placeholders, true, $expandImageMacros);
	}

	public static function transText($challenge, $key, array $placeholders = array())
	{
		return self::translate($challenge, $key, $placeholders, false, false);
	}

	private static function translate($challenge, $key, array $placeholders, $htmlOutput, $expandImageMacros)
	{
		$challengeDir = self::challengeDirectory($challenge);
		$definition = is_file($challengeDir . '/challenge.yaml') ? self::loadDefinition($challengeDir) : array();
		$translations = self::translations($definition, $challengeDir);
		$templateKey = self::translationKey($translations, $key);
		$template = $templateKey === null ? '' : $translations[$templateKey];
		if (is_array($template)) {
			return $template;
		}
		$template = is_string($template) ? $template : '';
		preg_match_all('/\{([a-z][a-z0-9_]*)\}/i', $template, $matches);
		$names = array_values(array_unique($matches[1]));
		$definitionPlaceholders = isset($definition['placeholders']) && is_array($definition['placeholders'])
			? self::normalizeHTMLPlaceholders($definition['placeholders'])
			: array();
		$definitionPlaceholders = self::expandStaticPlaceholderTranslations(
			$definitionPlaceholders,
			$translations,
			$expandImageMacros
		);
		$normalizedArguments = array();
		$htmlArguments = array();
		foreach ($placeholders as $name => $value) {
			$html = is_string($name) && substr($name, -5) === '_html';
			$targetName = is_int($name) ? (isset($names[$name]) ? $names[$name] : 'arg' . ($name + 1))
				: ($html ? substr($name, 0, -5) : $name);
			if (isset($htmlArguments[$targetName]) && !$html) {
				continue;
			}
			$value = is_scalar($value) || $value === null ? (string)$value : '';
			if ($html) {
				$value = new WCChallengeSafeHTML($value, true);
			}
			$normalizedArguments[$targetName] = $value;
			$htmlArguments[$targetName] = $html;
		}
		$normalized = array_merge($definitionPlaceholders, $normalizedArguments);
		$imageOptions = isset($definition['placeholders']) && is_array($definition['placeholders'])
			? $definition['placeholders']
			: array();
		return self::text(
			$translations,
			$key,
			$challengeDir,
			$normalized,
			$translations,
			$imageOptions,
			$expandImageMacros,
			$htmlOutput
		);
	}

	private static function challengeDirectory($challenge)
	{
		if (!defined('GWF_WWW_PATH')) {
			throw new RuntimeException('GWF_WWW_PATH is not defined');
		}
		$root = realpath(GWF_WWW_PATH);
		$path = realpath(GWF_WWW_PATH . ltrim((string)$challenge->getVar('chall_url'), '/'));
		if ($path === false || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0) {
			throw new RuntimeException('Challenge path is invalid');
		}
		return dirname($path);
	}

	private static function solutionOptions($solution)
	{
		if (!is_array($solution)) {
			return 0;
		}
		$options = 0;
		if (isset($solution['case_sensitive']) && !$solution['case_sensitive']) {
			$options |= WC_Challenge::CHALL_CASE_I;
		}
		if (!empty($solution['no_spaces'])) {
			$options |= WC_Challenge::CHALL_NO_SPACES;
		}
		if (!empty($solution['hashed_password'])) {
			$options |= WC_Challenge::CHALL_HASHED_PW;
		}
		return $options;
	}

	private static function translations(array $definition, $challengeDir)
	{
		$cacheKey = realpath($challengeDir);
		$translations = isset($definition['translations']) ? $definition['translations'] : array();
		if (!$translations) {
			$translations = self::legacyTranslations($challengeDir);
		}
		foreach ($translations as $iso => $translation) {
			if (is_string($translation)) {
				$path = realpath($challengeDir . '/' . $translation);
				if ($path === false || strpos($path, realpath($challengeDir) . DIRECTORY_SEPARATOR) !== 0) {
					throw new RuntimeException('Translation path is outside the challenge directory');
				}
				$translations[$iso] = Yaml::parseFile($path);
			}
		}
		GWF_Language::init();
		GWF_HTML::init();
		$iso = GWF_Language::getCurrentISO();
		if (isset(self::$translationCache[$cacheKey]) && array_key_exists($iso, self::$translationCache[$cacheKey])) {
			return self::$translationCache[$cacheKey][$iso];
		}
		$english = isset($translations['en']) ? $translations['en'] : array();
		if ($iso === 'en' || !isset($translations[$iso])) {
			return self::$translationCache[$cacheKey][$iso] = $english;
		}
		return self::$translationCache[$cacheKey][$iso] = array_merge($english, $translations[$iso]);
	}

	private static function normalizeHTMLPlaceholders(array $placeholders)
	{
		$normalized = array();
		$htmlNames = array();
		foreach ($placeholders as $name => $value) {
			$html = is_string($name) && substr($name, -5) === '_html';
			$targetName = $html ? substr($name, 0, -5) : $name;
			if (isset($htmlNames[$targetName]) && !$html) {
				continue;
			}
			if ($html) {
				if (is_callable($value)) {
					$callback = $value;
					$value = function($chall, $currentPlaceholders) use ($callback) {
						return new WCChallengeSafeHTML(call_user_func($callback, $chall, $currentPlaceholders), true);
					};
				} else {
					$value = new WCChallengeSafeHTML(is_scalar($value) || $value === null ? (string)$value : '', true);
				}
			}
			$normalized[$targetName] = $value;
			$htmlNames[$targetName] = $html;
		}
		return $normalized;
	}

	private static function expandStaticPlaceholderTranslations(
		array $placeholders,
		array $translations,
		$allowImageMacros = false
	)
	{
		foreach ($placeholders as $name => $value) {
			$html = $value instanceof WCChallengeSafeHTML;
			$valueAllowsImageMacros = $html && $value->allowsImageMacros();
			if ($html) {
				$value = $value->value();
			} elseif (is_string($value)) {
				$value = html_escape($value);
			} else {
				continue;
			}
			$value = preg_replace_callback('/\{([a-z][a-z0-9_]*)\}/', function($matches) use ($translations, $placeholders) {
				$translationKey = $matches[1];
				if (array_key_exists($translationKey, $placeholders)) {
					return $matches[0];
				}
				$htmlKey = $translationKey . '_html';
				if (isset($translations[$htmlKey]) && is_string($translations[$htmlKey])) {
					return $translations[$htmlKey];
				}
				if (isset($translations[$translationKey]) && is_string($translations[$translationKey])) {
					return nl2br(html_escape($translations[$translationKey]));
				}
				return $matches[0];
			}, $value);
			$placeholders[$name] = new WCChallengeSafeHTML($value, $valueAllowsImageMacros || $allowImageMacros);
		}
		return $placeholders;
	}

	private static function legacyTranslations($challengeDir)
	{
		$translations = array();
		foreach (glob($challengeDir . '/lang/chall_*.php') as $file) {
			$iso = basename($file, '.php');
			$iso = substr($iso, strlen('chall_'));
			$lang = array();
			require $file;
			if (isset($lang) && is_array($lang)) {
				$translations[$iso] = $lang;
			}
		}
		return $translations;
	}

	private static function text(
		array $translations,
		$key,
		$challengeDir,
		array $placeholders = array(),
		array $context = array(),
		array $imageOptions = array(),
		$expandImageMacros = false,
		$htmlOutput = true
	)
	{
		$htmlKey = $key . '_html';
		if ($htmlOutput && isset($translations[$htmlKey])) {
			$text = self::renderSourcePlaceholders($translations[$htmlKey], $challengeDir);
			if ($expandImageMacros) {
				$text = self::renderImagePlaceholders($text, $imageOptions, $context);
			}
			return self::replacePlaceholders(
				$text,
				$placeholders,
				$context,
				$imageOptions,
				$expandImageMacros,
				$htmlOutput
			);
		}
		if (!isset($translations[$key])) {
			if (!$htmlOutput && isset($translations[$htmlKey])) {
				$text = html_entity_decode(strip_tags((string)$translations[$htmlKey]), ENT_QUOTES, 'UTF-8');
				return self::replacePlaceholders($text, $placeholders, $context, $imageOptions, false, false);
			}
			return '';
		}
		$text = html_entity_decode((string)$translations[$key], ENT_QUOTES, 'UTF-8');
		if ($htmlOutput) {
			$text = nl2br(html_escape($text));
		}
		if ($expandImageMacros) {
			$text = self::renderImagePlaceholders($text, $imageOptions, $context);
		}
		return self::replacePlaceholders(
			$text,
			$placeholders,
			$context,
			$imageOptions,
			$expandImageMacros,
			$htmlOutput
		);
	}

	private static function replacePlaceholders(
		$text,
		array $placeholders,
		array $context = array(),
		array $imageOptions = array(),
		$expandImageMacros = false,
		$htmlOutput = true
	)
	{
		if ($htmlOutput) {
			$text = preg_replace_callback('/\{site:([^}]+)\}/', function($matches) {
				$classname = trim($matches[1]);
				if (!array_key_exists($classname, self::$sitePlaceholderCache)) {
					self::$sitePlaceholderCache[$classname] = WC_Site::getByClassName($classname);
				}
				$site = self::$sitePlaceholderCache[$classname];
				if (!$site) {
					return html_escape($classname);
				}
				return '<a href="' . html_escape($site->getURL()) . '" style="color: #eee;">'
					. html_escape($site->getSitename()) . '</a>';
			}, $text);
			$text = preg_replace_callback('/\{user:([^}]+)\}/', function($matches) {
				$name = trim($matches[1]);
				if (!array_key_exists($name, self::$userPlaceholderCache)) {
					self::$userPlaceholderCache[$name] = GWF_User::getByName($name);
				}
				$user = self::$userPlaceholderCache[$name];
				if (!$user) {
					return html_escape($name);
				}
				return '<a href="' . html_escape($user->getProfileHREF()) . '">'
					. html_escape($user->getVar('user_name')) . '</a>';
			}, $text);
		}
		$text = preg_replace_callback('/\{([a-z][a-z0-9_]*)\}/', function($matches) use ($context, $placeholders, $imageOptions, $expandImageMacros, $htmlOutput) {
			$name = $matches[1];
			if (array_key_exists($name, $placeholders)) {
				return $matches[0];
			}
			$htmlKey = $name . '_html';
			if (isset($context[$htmlKey]) && is_string($context[$htmlKey])) {
				if (!$htmlOutput) {
					return isset($context[$name]) && is_string($context[$name])
						? $context[$name]
						: html_entity_decode(strip_tags($context[$htmlKey]), ENT_QUOTES, 'UTF-8');
				}
				return $expandImageMacros
					? self::renderImagePlaceholders($context[$htmlKey], $imageOptions, $context)
					: $context[$htmlKey];
			}
			if (isset($context[$name]) && is_string($context[$name])) {
				return $htmlOutput
					? nl2br(html_escape($context[$name]))
					: $context[$name];
			}
			return $matches[0];
		}, $text);
		$values = array();
		foreach ($placeholders as $name => $value) {
			if (is_callable($value)) {
				if (strpos($text, '{' . $name . '}') === false && !preg_match('/%(?:[0-9]+\$)?s/', $text)) {
					continue;
				}
				$value = call_user_func($value, self::get(), $placeholders);
			}
			$html = $value instanceof WCChallengeSafeHTML;
			if ($html) {
				if ($expandImageMacros && $value->allowsImageMacros()) {
					$value = self::renderImagePlaceholders($value->value(), $imageOptions, $context);
				} else {
					$value = $value->value();
				}
			}
			$value = preg_replace_callback('/\{([A-Z][A-Z0-9_]*)\}/', function($matches) {
				if (in_array($matches[1], self::$constantPlaceholders, true) && defined($matches[1])) {
					return (string)constant($matches[1]);
				}
				return $matches[0];
			}, (string)$value);
			if ($html) {
				$value = preg_replace_callback('/\{([a-z][a-z0-9_]*)\}/', function($matches) use ($context, $placeholders) {
					$name = $matches[1];
					if (array_key_exists($name, $placeholders)) {
						return $matches[0];
					}
					$htmlKey = $name . '_html';
					if (isset($context[$htmlKey]) && is_string($context[$htmlKey])) {
						return $context[$htmlKey];
					}
					if (isset($context[$name]) && is_string($context[$name])) {
						return nl2br(html_escape($context[$name]));
					}
					return $matches[0];
				}, $value);
			}
			if (!$html && $htmlOutput) {
				$value = html_escape($value);
			} elseif ($html && !$htmlOutput) {
				$value = html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8');
			}
			$values[] = $value;
			$text = str_replace('{' . $name . '}', (string)$value, $text);
		}
		if ($values && preg_match('/%(?:[0-9]+\$)?s/', $text)) {
			$formatted = @vsprintf($text, $values);
			if ($formatted !== false) {
				$text = $formatted;
			}
		}
		return $text;
	}

	private static function renderImagePlaceholders($text, array $options, array $translations)
	{
		return preg_replace_callback('/\{image:([^}]+)\}/', function($matches) use ($options, $translations) {
			$source = html_escape($matches[1]);
			$attributes = '';
			foreach (array('width', 'height') as $dimension) {
				$key = 'image_' . $dimension;
				if (isset($options[$key]) && is_numeric($options[$key]) && (int)$options[$key] > 0) {
					$attributes .= ' ' . $dimension . '="' . (int)$options[$key] . '"';
				}
			}
			foreach (array('title', 'alt') as $attribute) {
				$key = 'image_' . $attribute;
				$value = array_key_exists($key, $translations) ? $translations[$key]
					: (isset($options[$key]) ? $options[$key] : null);
				if (is_scalar($value)) {
					$attributes .= ' ' . $attribute . '="' . html_escape((string)$value) . '"';
				}
			}
			return '<div class="wc_challenge_image"><img src="' . $source . '"' . $attributes . ' /></div>';
		}, $text);
	}

	private static function renderSourcePlaceholders($text, $challengeDir)
	{
		return preg_replace_callback('/\{\{source:([^}|]+)(?:\|([^}]+))?\}\}/', function($matches) use ($challengeDir) {
			$relativePath = trim($matches[1]);
			$root = realpath($challengeDir);
			$path = realpath($challengeDir . '/' . $relativePath);
			if ($path === false || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0) {
				throw new RuntimeException('Source path is outside the challenge directory');
			}
			$language = isset($matches[2]) && trim($matches[2]) !== ''
				? trim($matches[2])
				: strtolower(pathinfo($path, PATHINFO_EXTENSION));
			return self::sourceCode($path, $language, $relativePath);
		}, (string)$text);
	}

	private static function readSolution(array $solution, $challengeDir)
	{
		$type = isset($solution['type']) ? $solution['type'] : 'plaintext';
		if ($type === 'global') {
			$definition = self::loadDefinition($challengeDir);
			$file = dirname(__DIR__) . '/../solutions.yaml';
			if (!is_file($file)) {
				throw new RuntimeException('Global solutions file is missing');
			}
			$catalog = Yaml::parseFile($file);
			foreach ((array)$catalog as $entry) {
				if (is_array($entry) && isset($entry['title']) && $entry['title'] === $definition['title']) {
					if (!array_key_exists('solution', $entry) || $entry['solution'] === false || $entry['solution'] === null || $entry['solution'] === 'None') {
						throw new RuntimeException('Global solution is missing: ' . $definition['title']);
					}
					return (string)$entry['solution'];
				}
			}
			throw new RuntimeException('Global solution is missing: ' . $definition['title']);
		}
		if ($type === 'plaintext') {
			return (string)$solution['value'];
		}
		if ($type === 'hash' && array_key_exists('value', $solution)) {
			return (string)$solution['value'];
		}
		$path = realpath($challengeDir . '/' . $solution['path']);
		if ($path === false || strpos($path, realpath($challengeDir) . DIRECTORY_SEPARATOR) !== 0) {
			throw new RuntimeException('Solution path is outside the challenge directory');
		}
		if ($type === 'file') {
			return file_get_contents($path);
		}
		if ($type === 'require') {
			$value = require $path;
			if (isset($solution['extract'])) {
				foreach ((array)$solution['extract'] as $key) {
					if (!is_array($value) || !array_key_exists($key, $value)) {
						throw new RuntimeException('Required solution has no extract key: ' . $key);
					}
					$value = $value[$key];
				}
			}
			if (!is_scalar($value)) {
				throw new RuntimeException('Required solution must return a scalar or define solution.extract');
			}
			return (string)$value;
		}
		return null;
	}
}
