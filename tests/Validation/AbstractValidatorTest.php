<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\Validation;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\Rule\Nested;
use Ecommpay\Exception\ValidationException;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class AbstractValidatorTest extends TestCase
{
    private function createValidator(array $rulesMap): AbstractValidator
    {
        return new class ($rulesMap) extends AbstractValidator {
            private array $rulesMap;

            public function __construct(array $rulesMap)
            {
                $this->rulesMap = $rulesMap;
            }

            protected function rules(): array
            {
                return $this->rulesMap;
            }
        };
    }

    // --- Base cases ---

    public function testDoesNotThrowWhenAllRulesPass(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->method('validate')->willReturn(null);

        $validator = $this->createValidator(['name' => $rule]);
        $dto = new stdClass();
        $dto->name = 'John';

        $validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testThrowsValidationExceptionWhenRuleFails(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->method('validate')->willReturn('name is required');

        $validator = $this->createValidator(['name' => $rule]);

        $this->expectException(ValidationException::class);
        $validator->validate(new stdClass());
    }

    public function testErrorsArrayContainsCorrectFieldAndMessage(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->method('validate')->willReturn('name is required');

        $validator = $this->createValidator(['name' => $rule]);

        try {
            $validator->validate(new stdClass());
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $this->assertSame(['name' => ['name is required']], $e->getErrors());
        }
    }

    public function testAccumulatesErrorsFromMultipleFields(): void
    {
        $ruleA = $this->createMock(RuleInterface::class);
        $ruleA->method('validate')->willReturn('name is required');

        $ruleB = $this->createMock(RuleInterface::class);
        $ruleB->method('validate')->willReturn('email is invalid');

        $validator = $this->createValidator(['name' => $ruleA, 'email' => $ruleB]);

        try {
            $validator->validate(new stdClass());
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $this->assertSame([
                'name'  => ['name is required'],
                'email' => ['email is invalid'],
            ], $e->getErrors());
        }
    }

    public function testDoesNotAddErrorForFieldsThatPass(): void
    {
        $failingRule = $this->createMock(RuleInterface::class);
        $failingRule->method('validate')->willReturn('name is required');

        $passingRule = $this->createMock(RuleInterface::class);
        $passingRule->method('validate')->willReturn(null);

        $validator = $this->createValidator(['name' => $failingRule, 'email' => $passingRule]);

        try {
            $validator->validate(new stdClass());
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('name', $errors);
            $this->assertArrayNotHasKey('email', $errors);
        }
    }

    // --- Path (path) and prefix ---

    public function testUsesFieldNameAsPathWhenPrefixIsEmpty(): void
    {
        $dto = new stdClass();
        $dto->amount = 100;

        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())
            ->method('validate')
            ->with('amount', 100, new ValidationContext($dto))
            ->willReturn(null);

        $validator = $this->createValidator(['amount' => $rule]);
        $validator->validate($dto);
    }

    public function testPrependsPrefixToErrorPath(): void
    {
        $rule = $this->createMock(RuleInterface::class);
        $rule->method('validate')->willReturn('card_number is required');

        $validator = $this->createValidator(['card_number' => $rule]);

        try {
            $validator->validate(new stdClass(), 'payment');
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('payment.card_number', $errors);
            $this->assertSame(['card_number is required'], $errors['payment.card_number']);
        }
    }

    public function testTreatsMissingDtoPropertyAsNull(): void
    {
        $dto = new stdClass();

        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())
            ->method('validate')
            ->with('amount', null, new ValidationContext($dto))
            ->willReturn(null);

        $validator = $this->createValidator(['amount' => $rule]);
        $validator->validate($dto);
    }

    public function testPassesSameDtoInstanceToRule(): void
    {
        $dto = new stdClass();
        $dto->email = 'test@example.com';

        $rule = $this->createMock(RuleInterface::class);
        $rule->expects($this->once())
            ->method('validate')
            ->with(
                'email',
                'test@example.com',
                $this->callback(function (ValidationContext $context) use ($dto): bool {
                    return $context->getCurrent() === $dto;
                })
            )
            ->willReturn(null);

        $validator = $this->createValidator(['email' => $rule]);
        $validator->validate($dto);
    }

    // --- Processing Nested-rules ---

    public function testCallsNestedRuleWithValueAndFieldPath(): void
    {
        $dto = new stdClass();
        $addressDto = new stdClass();
        $dto->address = $addressDto;

        $innerValidator = $this->createMock(AbstractValidator::class);
        $innerValidator->expects($this->once())
            ->method('validate')
            ->with($addressDto, 'address');

        $validator = $this->createValidator(['address' => new Nested($innerValidator, false)]);
        $validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testNestedRuleUsesPrefixedPath(): void
    {
        $dto = new stdClass();
        $addressDto = new stdClass();
        $dto->address = $addressDto;

        $innerValidator = $this->createMock(AbstractValidator::class);
        $innerValidator->expects($this->once())
            ->method('validate')
            ->with($addressDto, 'shipping.address');

        $validator = $this->createValidator(['address' => new Nested($innerValidator, false)]);
        $validator->validate($dto, 'shipping');
    }

    public function testDoesNotAddErrorsWhenNestedValidatorPasses(): void
    {
        $dto = new stdClass();
        $dto->address = new stdClass();

        $innerValidator = $this->createMock(AbstractValidator::class);
        $innerValidator->expects($this->once())->method('validate');

        $validator = $this->createValidator(['address' => new Nested($innerValidator, false)]);
        $validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testMergesErrorsFromNestedValidationException(): void
    {
        $dto = new stdClass();
        $dto->address = new stdClass();

        $innerValidator = $this->createMock(AbstractValidator::class);
        $innerValidator->method('validate')
            ->willThrowException(new ValidationException([
                'address.city' => ['address.city is required'],
            ]));

        $validator = $this->createValidator(['address' => new Nested($innerValidator, false)]);

        try {
            $validator->validate($dto);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $this->assertSame(
                ['address.city' => ['address.city is required']],
                $e->getErrors()
            );
        }
    }

    public function testMergesNestedErrorsWithRegularRuleErrors(): void
    {
        $dto = new stdClass();
        $dto->address = new stdClass();

        $nameRule = $this->createMock(RuleInterface::class);
        $nameRule->method('validate')->willReturn('name is required');

        $innerValidator = $this->createMock(AbstractValidator::class);
        $innerValidator->method('validate')
            ->willThrowException(new ValidationException([
                'address.city' => ['address.city is required'],
            ]));

        $validator = $this->createValidator([
            'name'    => $nameRule,
            'address' => new Nested($innerValidator, false),
        ]);

        try {
            $validator->validate($dto);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $this->assertSame([
                'name'         => ['name is required'],
                'address.city' => ['address.city is required'],
            ], $e->getErrors());
        }
    }
}
