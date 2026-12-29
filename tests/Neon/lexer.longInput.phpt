<?php declare(strict_types=1);

/**
 * Test: the lexer and long input, in time linear to its length, even without JIT.
 * @phpIni pcre.jit=0
 */

use Nette\Neon\{Exception, Lexer, Token, Trivia};
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('tokens and trivia of megabytes', function () {
	$long = str_repeat('a', 5_000_000);
	foreach (["'$long'", "\"$long\"", "'it''s $long'", "\"\\n$long\""] as $string) {
		Assert::same(Token::String, new Lexer()->tokenize($string)[0]->kind);
	}
	Assert::exception(fn() => new Lexer()->tokenize("'$long"), Exception::class, "Unexpected ''aaaa%a%");

	foreach (["#$long" => Trivia::Comment, str_repeat(" \t", 2_500_000) => Trivia::Whitespace] as $text => $kind) {
		$trivia = new Lexer()->tokenize($text)[0]->leadingTrivia;
		Assert::same([$kind], array_map(fn(Trivia $t) => $t->kind, $trivia));
		Assert::true($trivia[0]->text === $text);
	}
});


test('position of an invalid byte after megabytes', function () {
	foreach (['a', 'č'] as $char) {
		Assert::exception(
			fn() => new Lexer()->tokenize("a\n" . str_repeat($char, 2_000_000) . "\xFF" . $char),
			Exception::class,
			'Invalid UTF-8 sequence. on line 2 at column 2000001',
		);
	}
});


test('many unclosed multiline strings', function () {
	foreach (["'''" => "'''", '"""' => '"'] as $opening => $unexpected) {
		$start = hrtime(true);
		Assert::exception(
			fn() => new Lexer()->tokenize(str_repeat("a: $opening\n", 25_000)),
			Exception::class,
			"Unexpected '$unexpected<new line>a: $opening<new line>%a%' on line 1 at column %d%",
		);
		Assert::true((hrtime(true) - $start) / 1e9 < 2);
	}
});
