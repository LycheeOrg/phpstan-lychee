<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\DisallowedConstructs;

use Lycheeorg\PHPStan\Rules\DisallowedConstructs\DisallowedBooleanCastRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<DisallowedBooleanCastRule>
 */
final class DisallowedBooleanCastRuleTest extends RuleTestCase
{
	protected function getRule(): Rule
	{
		return new DisallowedBooleanCastRule();
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/boolean-cast.php'], [
			['Cast to bool is forbidden.', 9],
			['Cast to bool is forbidden.', 14],
		]);
	}
}
