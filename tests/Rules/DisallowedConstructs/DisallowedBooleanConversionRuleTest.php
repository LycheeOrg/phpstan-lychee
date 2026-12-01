<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\DisallowedConstructs;

use Lycheeorg\PHPStan\Rules\DisallowedConstructs\DisallowedBooleanConversionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<DisallowedBooleanConversionRule>
 */
final class DisallowedBooleanConversionRuleTest extends RuleTestCase
{
	protected function getRule(): Rule
	{
		return new DisallowedBooleanConversionRule();
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/boolean-conversion.php'], [
			['Conversion to boolean is forbidden.', 9],
			['Conversion to boolean is forbidden.', 14],
			['Conversion to boolean is forbidden.', 39],
		]);
	}
}
