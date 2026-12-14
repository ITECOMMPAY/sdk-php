<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\RedirectParamsValidator;
use Ecommpay\PaymentPage\Dto\RedirectParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class RedirectParamsValidatorTest extends TestCase
{
    private RedirectParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new RedirectParamsValidator();
    }

    private function getErrors(RedirectParams $redirect): array
    {
        try {
            $this->validator->validate($redirect);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    public function testDoesNotThrowWhenAllModesAreNull(): void
    {
        $this->validator->validate(new RedirectParams());

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenRedirectFailModeIsInvalid(): void
    {
        $redirect = new RedirectParams();
        $redirect->redirectFailMode = 'invalid_mode';

        $errors = $this->getErrors($redirect);

        $this->assertArrayHasKey('redirectFailMode', $errors);
    }

    public function testRedirectTokenizeModeRejectsBlankPageUnlikeFailAndSuccessModes(): void
    {
        $redirect = new RedirectParams();
        $redirect->redirectTokenizeMode = RedirectParams::REDIRECT_MODE_BLANK_PAGE;

        $errors = $this->getErrors($redirect);

        $this->assertArrayHasKey('redirectTokenizeMode', $errors);
    }

    public function testAccumulatesErrorsForMultipleInvalidModeFields(): void
    {
        $redirect = new RedirectParams();
        $redirect->redirectFailMode = 'invalid';
        $redirect->redirectSuccessMode = 'invalid';
        $redirect->redirectTokenizeMode = 'invalid';

        $errors = $this->getErrors($redirect);

        $this->assertCount(3, $errors);
    }
}
