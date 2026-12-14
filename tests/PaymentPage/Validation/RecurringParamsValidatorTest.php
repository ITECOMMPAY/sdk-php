<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\RecurringParams;
use Ecommpay\Exception\ValidationException;
use Ecommpay\PaymentPage\Validation\RecurringParamsValidator;
use PHPUnit\Framework\TestCase;

class RecurringParamsValidatorTest extends TestCase
{
    private RecurringParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new RecurringParamsValidator();
    }

    private function createValidRecurring(): RecurringParams
    {
        $recurring = new RecurringParams();
        $recurring->register = true;
        $recurring->type = RecurringParams::TYPE_REGULAR;
        $recurring->period = RecurringParams::PERIOD_MONTHLY;
        $recurring->amount = 100;
        $recurring->interval = 1;
        $recurring->time = '12:00:00';
        $recurring->startDate = null;
        $recurring->expiryDay = 15;
        $recurring->expiryMonth = 6;
        $recurring->expiryYear = (int)date('Y') + 1;
        $recurring->scheduledPaymentId = null;

        return $recurring;
    }

    private function getErrorsFromValidation(RecurringParams $recurring): array
    {
        try {
            $this->validator->validate($recurring);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    // Happy path
    public function testDoesNotThrowForFullyValidRecurring(): void
    {
        $this->validator->validate($this->createValidRecurring());

        $this->addToAssertionCount(1);
    }

    public function testDoesNotThrowWhenAllOptionalFieldsAreNull(): void
    {
        $recurring = new RecurringParams();

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenTypeIsNotInAllowedChoices(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->type = 'INVALID';

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('type', $errors);
        $this->assertSame(
            ['type must be one of: R, C, U'],
            $errors['type'],
        );
    }

    /**
     * @dataProvider validTypeProvider
     */
    public function testAcceptsAllValidTypeValues(string $type): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->type = $type;

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function validTypeProvider(): array
    {
        return [
            [RecurringParams::TYPE_REGULAR],
            [RecurringParams::TYPE_ONE_CLICK],
            [RecurringParams::TYPE_AUTO_PURCHASE],
        ];
    }

    public function testThrowsWhenPeriodIsNotInAllowedChoices(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->period = 'INVALID';

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('period', $errors);
        $this->assertSame(
            ['period must be one of: D, W, M, Q, Y'],
            $errors['period'],
        );
    }

    public function testThrowsWhenAmountIsBelowMinimum(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->amount = 0;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('amount', $errors);
        $this->assertSame(
            ['amount must be greater than or equal to 1'],
            $errors['amount'],
        );
    }

    public function testAcceptsAmountEqualToMinimum(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->amount = 1;

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenIntervalIsBelowRange(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->interval = 0;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('interval', $errors);
        $this->assertSame(
            ['interval must be between 1 and 100'],
            $errors['interval'],
        );
    }

    public function testThrowsWhenIntervalIsAboveRange(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->interval = 101;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('interval', $errors);
        $this->assertSame(
            ['interval must be between 1 and 100'],
            $errors['interval'],
        );
    }

    public function testThrowsWhenExpiryDayIsOutOfRange(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->expiryDay = 32;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('expiryDay', $errors);
        $this->assertSame(
            ['expiryDay must be between 1 and 31'],
            $errors['expiryDay'],
        );
    }

    public function testThrowsWhenExpiryMonthIsOutOfRange(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->expiryMonth = 13;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('expiryMonth', $errors);
        $this->assertSame(
            ['expiryMonth must be between 1 and 12'],
            $errors['expiryMonth'],
        );
    }

    public function testExpiryDayAndExpiryMonthRangesAreNotAccidentallySwapped(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->expiryDay = 31;
        $recurring->expiryMonth = 12;

        $this->validator->validate($recurring);

        $recurring->expiryMonth = 31;
        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('expiryMonth', $errors);
    }

    public function testThrowsWhenExpiryYearIsBeforeCurrentYear(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->expiryYear = (int)date('Y') - 1;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('expiryYear', $errors);
        $this->assertSame(
            [sprintf('expiryYear must be greater than or equal to %d', (int)date('Y'))],
            $errors['expiryYear'],
        );
    }

    public function testAcceptsExpiryYearEqualToCurrentYear(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->expiryYear = (int)date('Y');

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenScheduledPaymentIdExceedsMaxLength(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->scheduledPaymentId = str_repeat('a', 256);

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('scheduledPaymentId', $errors);
        $this->assertSame(
            ['scheduledPaymentId must not be longer than 255 characters'],
            $errors['scheduledPaymentId'],
        );
    }

    public function testAcceptsScheduledPaymentIdAtExactlyMaxLength(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->scheduledPaymentId = str_repeat('a', 255);
        $recurring->startDate = '01-01-2030'; // required if scheduledPaymentId is set

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenTimeDoesNotMatchFormat(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->time = '25:00:00';

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('time', $errors);
        $this->assertSame(
            ['time must match format H:i:s'],
            $errors['time'],
        );
    }

    public function testStartDateIsNotRequiredWhenScheduledPaymentIdIsNull(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->scheduledPaymentId = null;
        $recurring->startDate = null;

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testStartDateIsRequiredWhenScheduledPaymentIdIsSet(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->scheduledPaymentId = 'payment-123';
        $recurring->startDate = null;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('startDate', $errors);
        $this->assertSame(['startDate is required'], $errors['startDate']);
    }

    public function testStartDateValidWhenScheduledPaymentIdIsSetAndDateProvided(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->scheduledPaymentId = 'payment-123';
        $recurring->startDate = '15-06-2030';

        $this->validator->validate($recurring);

        $this->addToAssertionCount(1);
    }

    public function testAccumulatesErrorsFromMultipleInvalidFields(): void
    {
        $recurring = $this->createValidRecurring();
        $recurring->type = 'INVALID';
        $recurring->amount = 0;
        $recurring->expiryMonth = 13;

        $errors = $this->getErrorsFromValidation($recurring);

        $this->assertArrayHasKey('type', $errors);
        $this->assertArrayHasKey('amount', $errors);
        $this->assertArrayHasKey('expiryMonth', $errors);
        $this->assertCount(3, $errors);
    }
}
