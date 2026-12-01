<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\NamingConventions;

use Lycheeorg\PHPStan\Rules\NamingConventions\PrefixAbstractClassRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<PrefixAbstractClassRule>
 */
final class PrefixAbstractClassRuleTest extends RuleTestCase
{
	protected function getRule(): Rule
	{
		return new PrefixAbstractClassRule();
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/abstract-classes.php'], [
			['Abstract class name "Repository" must be prefixed with "Abstract" or "Base"', 15],
		]);
	}
}
