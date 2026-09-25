<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\RuleInterface;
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

        $result = $when->validate('amount', 100, new stdClass());

        $this->assertNull($result);
    }

    public function testDelegatesToInnerRuleWhenConditionIsTrue(): void
    {
        $dto = new stdClass();

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule
            ->expects($this->once())
            ->method('validate')
            ->with('amount', 100, $dto)
            ->willReturn(null);

        $when = new When(fn () => true, $innerRule);

        $result = $when->validate('amount', 100, $dto);

        $this->assertNull($result);
    }

    public function testReturnsInnerRuleErrorMessageWhenConditionIsTrue(): void
    {
        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->method('validate')->willReturn('amount is required');

        $when = new When(fn () => true, $innerRule);

        $result = $when->validate('amount', null, new stdClass());

        $this->assertSame('amount is required', $result);
    }

    public function testConditionReceivesDtoAsArgument(): void
    {
        $dto = new stdClass();
        $dto->type = 'card';

        $receivedDto = null;
        $condition = function ($passedDto) use (&$receivedDto) {
            $receivedDto = $passedDto;
            return true;
        };

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->method('validate')->willReturn(null);

        $when = new When($condition, $innerRule);
        $when->validate('field', 'value', $dto);

        $this->assertSame($dto, $receivedDto);
    }

    public function testConditionCanDependOnDtoStateToEnableRule(): void
    {
        $dto = new stdClass();
        $dto->type = 'card';

        $condition = fn (object $dto) => $dto->type === 'card';

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule
            ->expects($this->once())
            ->method('validate')
            ->willReturn('card_number is required');

        $when = new When($condition, $innerRule);
        $result = $when->validate('card_number', null, $dto);

        $this->assertSame('card_number is required', $result);
    }

    public function testConditionCanDependOnDtoStateToDisableRule(): void
    {
        $dto = new stdClass();
        $dto->type = 'wallet';

        $condition = fn (object $dto) => $dto->type === 'card';

        $innerRule = $this->createMock(RuleInterface::class);
        $innerRule->expects($this->never())->method('validate');

        $when = new When($condition, $innerRule);
        $result = $when->validate('card_number', null, $dto);

        $this->assertNull($result);
    }

    public function testIntegrationWithRealRule(): void
    {
        $required = new Required();

        $dto = new stdClass();
        $dto->paymentMethod = 'card';

        $condition = fn (object $dto) => $dto->paymentMethod === 'card';
        $when = new When($condition, $required);

        $resultWhenApplicable = $when->validate('card_number', null, $dto);
        $this->assertSame('card_number is required', $resultWhenApplicable);

        $dto->paymentMethod = 'wallet';
        $resultWhenNotApplicable = $when->validate('card_number', null, $dto);
        $this->assertNull($resultWhenNotApplicable);
    }
}
