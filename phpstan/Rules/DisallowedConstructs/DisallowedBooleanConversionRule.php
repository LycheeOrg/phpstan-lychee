<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Rules\DisallowedConstructs;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<FuncCall>
 */
class DisallowedBooleanConversionRule implements Rule
{
	public function getNodeType(): string
	{
		return FuncCall::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		// Dynamic calls such as $callback() have an expression instead of a name.
		if (!$node->name instanceof Name) {
			return [];
		}

		// Covers both `boolval()` and `\boolval()`; function names are case-insensitive.
		if ($node->name->toLowerString() !== 'boolval') {
			return [];
		}

		return [
			RuleErrorBuilder::message(
				'Conversion to boolean is forbidden.'
			)->identifier('casting.bool.forbidden')->build(),
		];
	}
}
