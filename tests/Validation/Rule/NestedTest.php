<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Nested;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;
use stdClass;

class NestedTest extends TestCase
{
    public function testDoesNothingWhenDtoIsNullAndNotRequired(): void
    {
        $validator = $this->createMock(AbstractValidator::class);
        $validator->expects($this->never())->method('validate');

        $rule = new Nested($validator, false);

        $rule->validate(null, 'recurring', new stdClass());

        // If no exception is thrown and the method completes without errors, the test passes
        $this->addToAssertionCount(1);
    }

    public function testDefaultRequiredIsFalseWhenNotSpecified(): void
    {
        $validator = $this->createMock(AbstractValidator::class);
        $validator->expects($this->never())->method('validate');

        $rule = new Nested($validator); // required is false by default

        $rule->validate(null, 'recurring', new stdClass());

        $this->addToAssertionCount(1);
    }

    public function testThrowsValidationExceptionWhenDtoIsNullAndRequired(): void
    {
        $validator = $this->createMock(AbstractValidator::class);
        $validator->expects($this->never())->method('validate');

        $rule = new Nested($validator, true);

        $this->expectException(ValidationException::class);

        $rule->validate(null, 'recurring', new stdClass());
    }

    public function testValidationExceptionContainsCorrectFieldAndMessageWhenRequired(): void
    {
        $validator = $this->createMock(AbstractValidator::class);
        $rule = new Nested($validator, true);

        try {
            $rule->validate(null, 'recurring', new stdClass());
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();

            $this->assertArrayHasKey('recurring', $errors);
            $this->assertSame(['recurring is required'], $errors['recurring']);
        }
    }

    public function testCallsValidateWhenDtoIsNotNull(): void
    {
        $dto = new stdClass();

        $validator = $this->createMock(AbstractValidator::class);
        $validator->expects($this->once())
            ->method('validate')
            ->with($dto, 'recurring');

        $rule = new Nested($validator, false);

        $rule->validate($dto, 'recurring', new stdClass());
    }

    public function testPropagatesExceptionThrownByNestedValidator(): void
    {
        $dto = new stdClass();

        $validator = $this->createMock(AbstractValidator::class);
        $validator->method('validate')
            ->willThrowException(
                new ValidationException(['nested_field' => ['nested_field is required']])
            );

        $rule = new Nested($validator, false);

        $this->expectException(ValidationException::class);

        $rule->validate($dto, 'recurring', new stdClass());
    }
}
