<?php declare(strict_types=1);

/**
 * Test: the lexer and time linear to the length of input, even without JIT.
 * @phpIni pcre.jit=0
 */

use Nette\Neon\{Exception, Lexer};
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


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
