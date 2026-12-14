<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Choice;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class ChoiceTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new Choice(['a', 'b', 'c']);

        $result = $rule->validate('status', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueIsInChoices(): void
    {
        $rule = new Choice(['pending', 'approved', 'declined']);

        $result = $rule->validate('status', 'approved', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorMessageWhenValueIsNotInChoices(): void
    {
        $rule = new Choice(['pending', 'approved', 'declined']);

        $result = $rule->validate('status', 'unknown', new ValidationContext(new stdClass()));

        $this->assertSame(
            'status must be one of: pending, approved, declined',
            $result,
        );
    }

    public function testStrictComparisonRejectsDifferentTypeWithSameValue(): void
    {
        $rule = new Choice([1, 2, 3]);

        $result = $rule->validate('code', '1', new ValidationContext(new stdClass()));

        $this->assertSame('code must be one of: 1, 2, 3', $result);
    }

    public function testStrictComparisonAcceptsExactTypeMatch(): void
    {
        $rule = new Choice([1, 2, 3]);

        $result = $rule->validate('code', 1, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testWorksWithIntegerChoicesAndIntegerValue(): void
    {
        $rule = new Choice([10, 20, 30]);

        $this->assertNull($rule->validate('amount', 20, new ValidationContext(new stdClass())));
        $this->assertSame(
            'amount must be one of: 10, 20, 30',
            $rule->validate('amount', 25, new ValidationContext(new stdClass())),
        );
    }

    public function testHandlesEmptyChoicesArrayWithNullValue(): void
    {
        $rule = new Choice([]);

        $result = $rule->validate('field', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }
}
