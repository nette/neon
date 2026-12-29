<?php declare(strict_types=1);

/**
 * Test: Nette\Neon\Neon::decode errors.
 */

use Nette\Neon\Neon;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


Assert::exception(
	fn() => Neon::decode("Hello\nWorld"),
	Nette\Neon\Exception::class,
	"Unexpected 'World' on line 2 at column 1",
);


Assert::exception(
	fn() => Neon::decode('"\uD801"'),
	Nette\Neon\Exception::class,
	'Invalid UTF-8 sequence \uD801 on line 1 at column 1',
);


Assert::exception(
	fn() => Neon::decode("a: \xC3\x28"),
	Nette\Neon\Exception::class,
	'Invalid UTF-8 sequence.',
);


Assert::exception(
	fn() => Neon::decode("- Dave,\n- Rimmer,\n- Kryten,\n"),
	Nette\Neon\Exception::class,
	"Unexpected ',' on line 1 at column 7",
);


Assert::exception(
	fn() => Neon::decode('item [a, b]'),
	Nette\Neon\Exception::class,
	"Unexpected ',' on line 1 at column 8",
);


Assert::exception(
	fn() => Neon::decode('{,}'),
	Nette\Neon\Exception::class,
	"Unexpected ',' on line 1 at column 2",
);


Assert::exception(
	fn() => Neon::decode('{a, ,}'),
	Nette\Neon\Exception::class,
	"Unexpected ',' on line 1 at column 5",
);


Assert::exception(
	fn() => Neon::decode('"'),
	Nette\Neon\Exception::class,
	"Unexpected '\"' on line 1 at column 1",
);


Assert::exception(
	fn() => Neon::decode("\ta:\n b:"),
	Nette\Neon\Exception::class,
	'Invalid combination of tabs and spaces on line 2 at column 2',
);


Assert::exception(
	fn() => Neon::decode("- x: 20\n  - a: 10\n\tb: 10"),
	Nette\Neon\Exception::class,
	'Invalid combination of tabs and spaces on line 3 at column 2',
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		a:
		  b:
		 c: x

		XX),
	Nette\Neon\Exception::class,
	'Bad indentation on line 3 at column 2',
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		a: 1
		  b:
		XX),
	Nette\Neon\Exception::class,
	'Bad indentation on line 2 at column 3',
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		- x:
		 a: 10
		XX),
	Nette\Neon\Exception::class,
	'Bad indentation on line 2 at column 2',
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		- x: 20
		   a: 10
		XX),
	Nette\Neon\Exception::class,
	'Bad indentation on line 2 at column 4',
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		- x: 20
		 a: 10
		XX),
	Nette\Neon\Exception::class,
	'Bad indentation on line 2 at column 2',
);


// a block after dash indented by a tab fails as the two spaces would
Assert::exception(
	fn() => Neon::decode("- a: 1\n\t\tb: 2"),
	Nette\Neon\Exception::class,
	'Invalid combination of tabs and spaces on line 2 at column 3',
);


Assert::exception(
	fn() => Neon::decode("- a: 1\n\tb: 2\n\tc"),
	Nette\Neon\Exception::class,
	'Invalid combination of tabs and spaces on line 2 at column 2',
);


Assert::exception(
	fn() => Neon::decode("- a: 1\n    b: 2"),
	Nette\Neon\Exception::class,
	'Bad indentation on line 2 at column 5',
);


Assert::exception(
	fn() => Neon::decode('- x: y:'),
	Nette\Neon\Exception::class,
	"Unexpected ':' on line 1 at column 7",
);


Assert::exception(
	fn() => Neon::decode(
		<<<'XX'

			foo:
			bar

			XX,
	),
	Nette\Neon\Exception::class,
	"Unexpected '<new line>' on line 3 at column 4",
);


Assert::exception(
	fn() => Neon::decode(<<<'XX'
		a: 1
		a: 2
		XX),
	Nette\Neon\Exception::class,
	"Duplicated key 'a' on line 2 at column 1",
);


Assert::exception(
	fn() => Neon::decode('{9223372036854775807: a, b}'),
	Nette\Neon\Exception::class,
	'Implicit key overflow on line 1 at column 26',
);


Assert::exception(
	fn() => Neon::decode("9223372036854775806: a\n- b\n- c"),
	Nette\Neon\Exception::class,
	'Implicit key overflow on line 3 at column 3',
);


Assert::exception(
	fn() => Neon::decode("9223372036854775806: a\n- b\n-"),
	Nette\Neon\Exception::class,
	'Implicit key overflow on line 3 at column 1',
);


Assert::exception(
	fn() => Neon::decode('{ []: foo }'),
	Nette\Neon\Exception::class,
	'Unacceptable key on line 1 at column 3',
);


Assert::exception(
	fn() => Neon::decode('[]: foo'),
	Nette\Neon\Exception::class,
	'Unacceptable key on line 1 at column 1',
);


Assert::exception(
	fn() => Neon::decode('{ - 1}'),
	Nette\Neon\Exception::class,
	"Unexpected '-' on line 1 at column 3",
);


// nesting up to the limit is fine
$expected = [];
for ($i = 1; $i < 500; $i++) {
	$expected = [$expected];
}

Assert::same($expected, Neon::decode(str_repeat('[', 500) . str_repeat(']', 500)));


Assert::exception(
	fn() => Neon::decode(str_repeat('[', 501) . str_repeat(']', 501)),
	Nette\Neon\Exception::class,
	'Too deep nesting on line 1 at column 501',
);


// a block counts as a level too
Assert::exception(
	fn() => Neon::decode('a: ' . str_repeat('[', 1000)),
	Nette\Neon\Exception::class,
	'Too deep nesting on line 1 at column 503',
);


Assert::same(str_repeat('9', 256), Neon::decode(str_repeat('9', 256)));
Assert::same(
	'115792089237316195423570985008687907853269984665640564039457584007913129639935',
	Neon::decode('0b' . str_repeat('1', 256)),
);


foreach (['', '+', '-', '0x', '0o', '0b'] as $prefix) {
	Assert::exception(
		fn() => Neon::decode("a:\n\t- $prefix" . str_repeat('1', 257)),
		Nette\Neon\Exception::class,
		'Too long number on line 2 at column 4',
	);
}


Assert::exception(
	fn() => Neon::decode(str_repeat('0', 100_000) . ': key'),
	Nette\Neon\Exception::class,
	'Too long number on line 1 at column 1',
);


Assert::exception(
	fn() => Neon::decode('a() ' . str_repeat('1', 257)),
	Nette\Neon\Exception::class,
	'Too long number on line 1 at column 5',
);


// it is not reported as a wrong indentation of the block
Assert::exception(
	fn() => Neon::decode("- a: 1\n\tb: " . str_repeat('1', 257)),
	Nette\Neon\Exception::class,
	'Too long number on line 2 at column 5',
);


Assert::same(str_repeat('1', 100_000) . 'x', Neon::decode(str_repeat('1', 100_000) . 'x'));


// column is counted in characters, not bytes
Assert::exception(
	fn() => Neon::decode('žluťoučký: ]'),
	Nette\Neon\Exception::class,
	"Unexpected ']' on line 1 at column 12",
);


Assert::exception(
	fn() => Neon::decode("žluť: '''\n\tžluťoučký\n''' ]"),
	Nette\Neon\Exception::class,
	"Unexpected ']' on line 3 at column 5",
);


// long excerpts in error messages are truncated at character boundaries, so they stay valid UTF-8
Assert::exception(
	fn() => Neon::decode('`' . str_repeat('ž', 50)),
	Nette\Neon\Exception::class,
	"Unexpected '`" . str_repeat('ž', 39) . "' on line 1 at column 1",
);


Assert::exception(
	fn() => Neon::decode("a: 'v' '" . str_repeat('ž', 50) . "'"),
	Nette\Neon\Exception::class,
	"Unexpected ''" . str_repeat('ž', 39) . "' on line 1 at column 8",
);
