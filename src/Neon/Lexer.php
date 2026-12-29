<?php declare(strict_types=1);

/**
 * This file is part of the Nette Framework (https://nette.org)
 * Copyright (c) 2004 David Grudl (https://davidgrudl.com)
 */

namespace Nette\Neon;

use function count, strlen;


/** @internal */
final class Lexer
{
	public const Patterns = [
		// strings
		Token::String => <<<'XX'
			'''\n (?:(?: [^\n]++ | \n(?![\t ]*+''') )*+ \n)?[\t ]*+''' |
			"""\n (?:(?: [^\n]++ | \n(?![\t ]*+""") )*+ \n)?[\t ]*+""" |
			' (?: '' | [^'\n]++ )*+ ' |
			" (?: \\. | [^"\\\n]++ )*+ "
			XX,

		// literal / boolean / integer / float
		Token::Literal => <<<'XX'
			(?: [^#"',:=[\]{}()\n\t `-] | (?<!["']) [:-] [^"',=[\]{}()\n\t ] )
			(?:
				[^,:=\]})(\n\t ]++ |
				:(?! [\n\t ,\]})] | $ ) |
				[ \t]++ [^#,:=\]})(\n\t ]
			)*+
			XX,

		// punctuation
		Token::Char => '[,:=[\]{}()-]',

		// comment
		Token::Comment => '\#.*+',

		// new line
		Token::Newline => '\n++',

		// whitespace
		Token::Whitespace => '[\t ]++',
	];


	/** Tokenizes a NEON string into a TokenStream. Normalizes CR line endings. */
	public function tokenize(string $input): TokenStream
	{
		$input = str_replace("\r", '', $input);
		$pattern = '~(' . implode(')|(', self::Patterns) . ')~Amixu';
		$res = preg_match_all($pattern, $input, $matches, PREG_SET_ORDER);
		if ($res === false) {
			throw preg_last_error() === PREG_BAD_UTF8_ERROR
				? new Exception('Invalid UTF-8 sequence.')
				: new \RuntimeException('The lexer failed: ' . preg_last_error_msg());
		}

		$types = array_keys(self::Patterns);
		$offset = 0;

		$tokens = [];
		foreach ($matches as $match) {
			$type = $types[count($match) - 2];
			$tokens[] = new Token($match[0], $type === Token::Char ? $match[0] : $type);
			$offset += strlen($match[0]);
		}

		$stream = new TokenStream($tokens);
		if ($offset !== strlen($input)) {
			preg_match('~.{0,40}~Asu', $input, $m, offset: $offset); // truncating at a character boundary keeps the message valid UTF-8
			$s = str_replace("\n", '\n', $m[0] ?? '');
			$stream->error("Unexpected '$s'", count($tokens));
		}

		return $stream;
	}


	/** Checks whether the string must be quoted when encoding to NEON. */
	public static function requiresDelimiters(string $s): bool
	{
		return preg_match('~[\x00-\x1F]|^[+-]?\.?\d|^(true|false|yes|no|on|off|null)$~Di', $s)
			|| !preg_match('~^' . self::Patterns[Token::Literal] . '$~Dx', $s);
	}
}
