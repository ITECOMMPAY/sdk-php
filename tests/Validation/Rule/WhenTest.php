<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;
use Ecommpay\Validation\Rule\Required;

class WhenTest extends TestCase
{
    public function testReturnsNullWhenConditionIsFalseAndDoesNotCallInnerRule(): void
    {
        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->expects($this->never())->method('validate');

        $when = new When(fn () => false, $innerRule);

        $result = $when->validate('amount', 100, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testDelegatesToInnerRuleWhenConditionIsTrue(): void
    {
        $dto = new stdClass();

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule
            ->expects($this->once())
            ->method('validate')
            ->with('amount', 100, new ValidationContext($dto))
            ->willReturn(null);

        $when = new When(fn () => true, $innerRule);

        $result = $when->validate('amount', 100, new ValidationContext($dto));

        $this->assertNull($result);
    }

    public function testReturnsInnerRuleErrorMessageWhenConditionIsTrue(): void
    {
        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->method('validate')->willReturn('amount is required');

        $when = new When(fn () => true, $innerRule);

        $result = $when->validate('amount', null, new ValidationContext(new stdClass()));

        $this->assertSame('amount is required', $result);
    }

    public function testConditionReceivesDtoAsArgument(): void
    {
        $dto = new stdClass();
        $dto->type = 'card';

        $receivedDto = null;
        $condition = function (ValidationContext $context) use (&$receivedDto) {
            $receivedDto = $context->getCurrent();
            return true;
        };

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->method('validate')->willReturn(null);

        $when = new When($condition, $innerRule);
        $when->validate('field', 'value', new ValidationContext($dto));

        $this->assertSame($dto, $receivedDto);
    }

    public function testConditionCanDependOnDtoStateToEnableRule(): void
    {
        $dto = new stdClass();
        $dto->type = 'card';

        $condition = fn (ValidationContext $context) => $context->getCurrent()->type === 'card';

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule
            ->expects($this->once())
            ->method('validate')
            ->willReturn('card_number is required');

        $when = new When($condition, $innerRule);
        $result = $when->validate('card_number', null, new ValidationContext($dto));

        $this->assertSame('card_number is required', $result);
    }

    public function testConditionCanDependOnDtoStateToDisableRule(): void
    {
        $dto = new stdClass();
        $dto->type = 'wallet';

        $condition = fn (ValidationContext $context) => $context->getCurrent()->type === 'card';

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->expects($this->never())->method('validate');

        $when = new When($condition, $innerRule);
        $result = $when->validate('card_number', null, new ValidationContext($dto));

        $this->assertNull($result);
    }

    public function testIntegrationWithRealRule(): void
    {
        $required = new Required();

        $dto = new stdClass();
        $dto->paymentMethod = 'card';

        $condition = fn (ValidationContext $context) => $context->getCurrent()->paymentMethod === 'card';
        $when = new When($condition, $required);

        $resultWhenApplicable = $when->validate('card_number', null, new ValidationContext($dto));
        $this->assertSame('card_number is required', $resultWhenApplicable);

        $dto->paymentMethod = 'wallet';
        $resultWhenNotApplicable = $when->validate('card_number', null, new ValidationContext($dto));
        $this->assertNull($resultWhenNotApplicable);
    }
}
