<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;
use Ecommpay\Validation\Rule\Min;
use Ecommpay\Validation\Rule\Range;

class RulesTest extends TestCase
{
    public function testReturnsNullWhenRulesArrayIsEmpty(): void
    {
        $rules = new Rules([]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenAllRulesPass(): void
    {
        $ruleA = $this->createMock(RuleInterface::class);
        $ruleA->method('validate')->willReturn(null);

        $ruleB = $this->createMock(RuleInterface::class);
        $ruleB->method('validate')->willReturn(null);

        $rules = new Rules([$ruleA, $ruleB]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorFromSingleFailingRule(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->method('validate')->willReturn('field is invalid');

        $rules = new Rules([$rule]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertSame('field is invalid', $result);
    }

    public function testReturnsFirstErrorAndStopsIteratingWhenFirstRuleFails(): void
    {
        $failingRule = $this->createMock(RuleInterface::class);
        $failingRule->method('validate')->willReturn('first error');

        $secondRule = $this->createMock(RuleInterface::class);
        $secondRule->expects($this->never())->method('validate');

        $rules = new Rules([$failingRule, $secondRule]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertSame('first error', $result);
    }

    public function testReturnsErrorFromSecondRuleWhenFirstRulePasses(): void
    {
        $passingRule = $this->createMock(RuleInterface::class);
        $passingRule->method('validate')->willReturn(null);

        $failingRule = $this->createMock(RuleInterface::class);
        $failingRule->method('validate')->willReturn('second rule error');

        $rules = new Rules([$passingRule, $failingRule]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertSame('second rule error', $result);
    }

    public function testDoesNotCallRulesAfterFirstFailureAmongThreeRules(): void
    {
        $passingRule = $this->createMock(RuleInterface::class);
        $passingRule->method('validate')->willReturn(null);

        $failingRule = $this->createMock(RuleInterface::class);
        $failingRule->method('validate')->willReturn('error at second position');

        $neverCalledRule = $this->createMock(RuleInterface::class);
        $neverCalledRule->expects($this->never())->method('validate');

        $rules = new Rules([$passingRule, $failingRule, $neverCalledRule]);

        $result = $rules->validate('field', 'value', new ValidationContext(new stdClass()));

        $this->assertSame('error at second position', $result);
    }

    public function testPassesFieldValueAndDtoToEachRule(): void
    {
        $dto = new stdClass();
        $dto->someProperty = 'someValue';

        $rule = $this->createMock(RuleInterface::class);
        $rule
            ->expects($this->once())
            ->method('validate')
            ->with('amount', 100, new ValidationContext($dto))
            ->willReturn(null);

        $rules = new Rules([$rule]);

        $rules->validate('amount', 100, new ValidationContext($dto));
    }

    public function testAllRulesReceiveSameFieldValueAndDtoWhenNoFailureOccurs(): void
    {
        $dto = new stdClass();

        $ruleA = $this->createMock(RuleInterface::class);
        $ruleA
            ->expects($this->once())
            ->method('validate')
            ->with('email', 'test@example.com', new ValidationContext($dto))
            ->willReturn(null);

        $ruleB = $this->createMock(RuleInterface::class);
        $ruleB
            ->expects($this->once())
            ->method('validate')
            ->with('email', 'test@example.com', new ValidationContext($dto))
            ->willReturn(null);

        $rules = new Rules([$ruleA, $ruleB]);

        $result = $rules->validate('email', 'test@example.com', new ValidationContext($dto));

        $this->assertNull($result);
    }

    public function testWorksWithRealRuleImplementations(): void
    {
        $rules = new Rules([
            new Min(1),
            new Range(1, 100),
        ]);

        $this->assertNull($rules->validate('amount', 50, new ValidationContext(new stdClass())));

        $this->assertSame(
            'amount must be greater than or equal to 1',
            $rules->validate('amount', 0, new ValidationContext(new stdClass())),
        );
    }
}
