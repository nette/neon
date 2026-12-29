<?php declare(strict_types=1);

/**
 * Test: Nette\Neon\Neon::decode long input, even without JIT.
 * @phpIni pcre.jit=0
 */

use Nette\Neon\Neon;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


$long = str_repeat('a', 5_000_000);

Assert::true(Neon::decode("'$long'") === $long);
Assert::true(Neon::decode("\"$long\"") === $long);
Assert::true(Neon::decode("'it''s $long'") === "it's $long");
Assert::true(Neon::decode("\"\\n$long\"") === "\n$long");
Assert::true(Neon::decode("'''\n\t$long\n\t$long\n'''") === "$long\n$long");
Assert::true(Neon::decode("\"\"\"\n\t$long\n\t$long\n\"\"\"") === "$long\n$long");

Assert::exception(
	fn() => Neon::decode("'$long"),
	Nette\Neon\Exception::class,
	"Unexpected ''aaa%a%' on line 1 at column 1",
);


// a failure of PCRE is not an error of the input
ini_set('pcre.backtrack_limit', '10');
Assert::exception(
	fn() => Neon::decode("'''\n" . str_repeat("a\n", 1000) . "'''"),
	RuntimeException::class,
	'The lexer failed: %a%',
);
