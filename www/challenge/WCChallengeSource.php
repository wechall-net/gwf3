<?php

final class WCChallengeSource
{
	public static function sourceCode($file, $language = 'php', $title = null)
	{
		self::assertPublicSource($file);
		$isPhp = strtolower($language) === 'php';
		$tag = $isPhp ? 'php' : ($language === 'code' ? 'code' : 'code lang=' . $language);
		if ($title !== null) {
			$tag .= ' title=' . $title;
		}
		return GWF_Message::display('[' . $tag . ']' . file_get_contents($file) . '[/' . ($isPhp ? 'php' : 'code') . ']');
	}

	public static function redirectToIndex()
	{
		header('Location: index.php');
		exit;
	}

	public static function showSource($file)
	{
		self::assertPublicSource($file);
		if (!is_file($file)) {
			http_response_code(404);
			exit;
		}
		header('Content-Type: text/plain; charset=UTF-8');
		readfile($file);
		exit;
	}

	public static function resolveRequest(array $definition, $challengeDir)
	{
		$sourceRequest = self::requestedSource($definition);
		$sourcePath = $sourceRequest === null ? false : self::sourcePath($challengeDir, $sourceRequest[0]);
		if ($sourceRequest !== null && $sourceRequest[1]) {
			if ($sourcePath === false) {
				http_response_code(404);
				echo GWF_HTML::error('Source code', 'The requested source file is not available.', false);
				return false;
			}
			self::showSource($sourcePath);
		}
		return array('sourceRequest' => $sourceRequest, 'sourcePath' => $sourcePath);
	}

	public static function sourceButtons(array $definition, $challengePath, $sourceRequest, $sourcePath)
	{
		if (isset($definition['source_buttons']) && !$definition['source_buttons']) {
			if ($sourceRequest !== null && !$sourceRequest[1]) {
				$entry = $sourceRequest[0];
				$title = isset($entry['title']) ? $entry['title'] : $entry['file'];
				if ($sourcePath === false) {
					return GWF_HTML::error('Source code', 'The requested source file is not available.', false);
				}
				return GWF_Box::box(self::sourceHint() . self::highlightedSource($entry, $sourcePath), $title);
			}
			return '';
		}
		if (!isset($definition['source_code']) || !is_array($definition['source_code'])) {
			return '';
		}

		$buttons = array();
		$sourceCount = 0;
		foreach ($definition['source_code'] as $name => $source) {
			if ($name === 'default') {
				continue;
			}
			$entry = is_string($source) ? array('file' => $source) : $source;
			if (is_array($entry) && isset($entry['file'])) {
				$sourceCount++;
			}
		}
		$showingOnlyDefaultSource = $sourceCount === 1
			&& isset($definition['source_default'])
			&& $sourceRequest !== null
			&& !$sourceRequest[1]
			&& !isset($_GET['show'])
			&& !isset($_GET['highlight']);
		$baseUrl = isset($definition['url'])
			? GWF_WEB_ROOT . ltrim($definition['url'], '/')
			: GWF_WEB_ROOT . 'challenge/' . implode('/', array_map('rawurlencode', explode('/', $challengePath))) . '/index.php';
		foreach ($definition['source_code'] as $name => $source) {
			if ($name === 'default') {
				continue;
			}
			$entry = is_string($source) ? array('file' => $source) : $source;
			if (!is_array($entry) || !isset($entry['file'])) {
				continue;
			}
			$title = isset($entry['title']) ? $entry['title'] : $name;
			$separator = strpos($baseUrl, '?') === false ? '?' : '&';
			$linkHighlight = $baseUrl . $separator . 'highlight=' . rawurlencode($name);
			$highlight = !isset($entry['highlight']) || $entry['highlight'];
			$actions = '';
			if ($highlight && !$showingOnlyDefaultSource) {
				$selected = $sourceRequest !== null && !$sourceRequest[1] && $sourceRequest[0] === $entry;
				$actions .= GWF_Button::generic($title, $linkHighlight, 'generic', '', $selected);
			}
			if (!isset($entry['raw_source']) || $entry['raw_source']) {
				$linkRaw = $baseUrl . $separator . 'show=' . rawurlencode($name);
				$actions .= $highlight
					? '<a class="wc_source_raw" href="' . GWF_HTML::display($linkRaw) . '">' . GWF_HTML::display(WC_HTML::lang('source_code_raw')) . '</a>'
					: GWF_Button::generic($title, $linkRaw);
			}
			if ($actions !== '') {
				$buttons[] = '<li class="wc_source_file">' . $actions . '</li>';
			}
		}

		if (!$buttons) {
			return '';
		}
		$content = self::sourceHint() . '<ul class="wc_source_files">' . implode(PHP_EOL, $buttons) . '</ul>';
		if ($sourceRequest !== null && !$sourceRequest[1]) {
			if ($sourcePath === false) {
				return GWF_HTML::error('Source code', 'The requested source file is not available.', false);
			}
			$content .= self::highlightedSource($sourceRequest[0], $sourcePath);
		}
		return GWF_Box::box($content, WC_HTML::lang('source_code_title'));
	}

	private static function assertPublicSource($file)
	{
		$resolved = realpath($file);
		$basename = basename($file);
		$resolvedBasename = $resolved !== false ? basename($resolved) : null;
		if (in_array($basename, array('secret.php', 'solution.php', 'secrets.php'), true)
			|| in_array($resolvedBasename, array('secret.php', 'solution.php', 'secrets.php'), true)) {
			throw new RuntimeException('Private challenge declarations cannot be displayed as source');
		}
	}

	private static function requestedSource(array $definition)
	{
		$name = false;
		$raw = false;
		if (isset($_GET['show']) && is_string($_GET['show'])) {
			$name = $_GET['show'];
			$raw = true;
		} elseif (isset($_GET['highlight']) && is_string($_GET['highlight'])) {
			$name = $_GET['highlight'];
		}
		if ($name === false) {
			if (!isset($definition['source_default'])) {
				return null;
			}
			$entry = self::sourceEntry($definition, $definition['source_default']);
			if ($entry === null || (isset($entry['highlight']) && !$entry['highlight'])) {
				return null;
			}
			return array($entry, false);
		}
		$entry = self::sourceEntry($definition, $name);
		if ($entry === null && $name !== 'source') {
			$entry = self::sourceEntry($definition, 'source');
		}
		if ($entry === null && isset($definition['source_code']['default'])) {
			$entry = is_string($definition['source_code']['default'])
				? array('file' => $definition['source_code']['default'])
				: $definition['source_code']['default'];
		}
		if ($entry === null) {
			return null;
		}
		$raw = ($raw && (!isset($entry['raw_source']) || $entry['raw_source']))
			|| (isset($entry['highlight']) && !$entry['highlight']);
		return array($entry, $raw);
	}

	private static function sourceEntry(array $definition, $name)
	{
		if (!isset($definition['source_code']) || !is_array($definition['source_code'])) {
			return null;
		}
		$sources = $definition['source_code'];
		if (!isset($sources[$name])) {
			return null;
		}
		$entry = is_string($sources[$name]) ? array('file' => $sources[$name]) : $sources[$name];
		return is_array($entry) && isset($entry['file']) ? $entry : null;
	}

	private static function sourcePath($challengeDir, array $entry)
	{
		$sourceDir = isset($entry['root']) && $entry['root'] === 'core'
			? dirname(__DIR__, 2) . '/core' : $challengeDir;
		self::assertPublicSource($sourceDir . '/' . $entry['file']);
		$root = realpath($sourceDir);
		$path = realpath($sourceDir . '/' . $entry['file']);
		if ($path === false) {
			return false;
		}
		if (strpos($path, $root . DIRECTORY_SEPARATOR) !== 0) {
			throw new RuntimeException('Source path is outside the challenge directory');
		}
		return $path;
	}

	private static function highlightedSource(array $entry, $sourcePath)
	{
		$title = isset($entry['title']) ? $entry['title'] : $entry['file'];
		$language = isset($entry['language']) ? $entry['language'] : 'php';
		return self::sourceCode($sourcePath, $language, $title);
	}

	private static function sourceHint()
	{
		return '<p class="wc_source_hint">' . WC_HTML::lang('source_code_hint') . '</p>' . PHP_EOL;
	}
}
