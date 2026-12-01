<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\DisallowedConstructs\data;

function castIntToBool(int $value): bool
{
	return (bool) $value;
}

function castStringToBool(string $value): bool
{
	return (bool) $value;
}

function noCast(int $value): bool
{
	return $value !== 0;
}

function otherCast(string $value): int
{
	return (int) $value;
}
