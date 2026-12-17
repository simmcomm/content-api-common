<?php

namespace Flowly\Content\CommonTest\Request;

use Flowly\Content\Request\Constants;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

// constants only, no executable code
#[CoversNothing]
class ConstantsTest extends TestCase
{
    public function testEveryOrderByFieldHasDefaultDirection(): void
    {
        self::assertSame(Constants::ORDER_BY_FIELDS, array_keys(Constants::ORDER_DIR_DEFAULTS));
    }

    public function testDefaultDirectionsAreValid(): void
    {
        foreach (Constants::ORDER_DIR_DEFAULTS as $field => $dir) {
            self::assertContains($dir, ['asc', 'desc'], "default direction for '$field'");
        }

        self::assertSame('asc', Constants::ORDER_DIR_DEFAULTS['name']);
    }
}
