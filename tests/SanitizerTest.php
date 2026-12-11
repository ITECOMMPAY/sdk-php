<?php

declare(strict_types=1);

namespace Tests;

use Ecommpay\Sanitizer;
use PHPUnit\Framework\TestCase;

class SanitizerTest extends TestCase
{
    /**
     * @dataProvider removeSemicolonsDataProvider
     */
    public function testRemoveSemicolons(array $input, array $expected): void
    {
        self::assertSame($expected, Sanitizer::removeSemicolons($input));
    }

    public static function removeSemicolonsDataProvider(): iterable
    {
        yield 'empty array' => [
            'input' => [],
            'expected' => [],
        ];

        yield 'semicolon in string value' => [
            'input' => ['key' => 'val;ue;'],
            'expected' => ['key' => 'value'],
        ];

        yield 'semicolon in string key' => [
            'input' => ['k;e;y' => 'value'],
            'expected' => ['key' => 'value'],
        ];

        yield 'integer keys are untouched' => [
            'input' => [0 => 'val;ue', 1 => 'another_;value'],
            'expected' => [0 => 'value', 1 => 'another_value'],
        ];

        yield 'nested arrays are processed recursively' => [
            'input' => [
                'a;b' => [
                    'c;d' => 'val;ue',
                    'nested' => [
                        'e;f' => 'another_;value',
                    ],
                ],
            ],
            'expected' => [
                'ab' => [
                    'cd' => 'value',
                    'nested' => [
                        'ef' => 'another_value',
                    ],
                ],
            ],
        ];

        yield 'non-string scalar values are unchanged' => [
            'input' => [
                'int' => 42,
                'float' => 3.14,
                'bool' => true,
                'null' => null,
            ],
            'expected' => [
                'int' => 42,
                'float' => 3.14,
                'bool' => true,
                'null' => null,
            ],
        ];

        yield 'values without semicolons are unchanged' => [
            'input' => ['key' => 'value without semicolons'],
            'expected' => ['key' => 'value without semicolons'],
        ];

        yield 'string consisting only of semicolons becomes empty' => [
            'input' => [';' => ';'],
            'expected' => ['' => ''],
        ];

        yield 'mixed keys and values together' => [
            'input' => [
                'na;me' => 'Jo;hn',
                0 => 'fi;rst',
                'nested_;arr' => [
                    1 => 'se;cond',
                    'de;ep' => ['x;y' => 'z;z'],
                ],
            ],
            'expected' => [
                'name' => 'John',
                0 => 'first',
                'nested_arr' => [
                    1 => 'second',
                    'deep' => ['xy' => 'zz'],
                ],
            ],
        ];
    }
}
