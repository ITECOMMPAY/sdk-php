<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\IdentifyDocParams;
use Ecommpay\PaymentPage\Validation\IdentifyDocParamsValidator;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class IdentifyDocParamsValidatorTest extends TestCase
{
    private IdentifyDocParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new IdentifyDocParamsValidator();
    }

    public function testDoesNotThrowWhenIssueCountryIsNull(): void
    {
        $dto = new IdentifyDocParams();

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testDoesNotThrowWhenIssueCountryIsValid(): void
    {
        $dto = new IdentifyDocParams('US');

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenIssueCountryIsInvalidFormat(): void
    {
        $dto = new IdentifyDocParams('usa');

        try {
            $this->validator->validate($dto);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('issueCountry', $errors);
            $this->assertSame(
                ['issueCountry must be a valid ISO 3166-1 alpha-2 country code'],
                $errors['issueCountry']
            );
        }
    }
}
