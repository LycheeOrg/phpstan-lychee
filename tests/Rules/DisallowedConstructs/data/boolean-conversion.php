<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\DisallowedConstructs\data;

function unqualifiedBoolval(int $value): bool
{
	return boolval($value);
}

function fullyQualifiedBoolval(int $value): bool
{
	return \boolval($value);
}

function otherFunction(string $value): int
{
	return intval($value);
}

function dynamicCall(callable $callback): mixed
{
	return $callback();
}

function namespacedFunctionCall(): string
{
	return \Lycheeorg\PHPStan\Tests\Rules\DisallowedConstructs\data\otherNamespacedFunction();
}

function otherNamespacedFunction(): string
{
	return 'boolval';
}

function mixedCaseBoolval(int $value): bool
{
	return BoolVal($value);
}
