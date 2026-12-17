<?php

namespace Flowly\Content\CommonTest\Request;

use Flowly\Content\Request\Constants;
use Flowly\Content\Request\GetScenesLandingRequest;
use Flowly\Content\Request\GetScenesRequest;
use Flowly\Content\Request\GetSceneSuggestRequest;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Unless orderDir is set, it is left out of the query and the server's default for orderBy applies.
 */
#[CoversClass(GetScenesRequest::class)]
#[CoversClass(GetScenesLandingRequest::class)]
#[CoversClass(GetSceneSuggestRequest::class)]
class OrderDirTest extends TestCase
{
    public static function provideRequests(): iterable
    {
        yield 'GetScenesRequest' => [new GetScenesRequest()];
        yield 'GetScenesLandingRequest' => [new GetScenesLandingRequest()];
        yield 'GetSceneSuggestRequest' => [new GetSceneSuggestRequest('9fe133b0-daf3-49ab-a1db-dec10d038458')];
    }

    /**
     * @param GetScenesRequest|GetScenesLandingRequest|GetSceneSuggestRequest $request
     */
    #[DataProvider('provideRequests')]
    public function testUnsetDirectionFollowsOrderByDefault(object $request): void
    {
        foreach (Constants::ORDER_DIR_DEFAULTS as $field => $dir) {
            $request->setOrderBy($field);

            self::assertSame($dir, $request->getOrderDir(), "default direction for '$field'");
            self::assertNull($request->toArray()['orderDir']);
        }
    }

    /**
     * @param GetScenesRequest|GetScenesLandingRequest|GetSceneSuggestRequest $request
     */
    #[DataProvider('provideRequests')]
    public function testExplicitDirectionIsKeptAndCanBeReset(object $request): void
    {
        $request->setOrderBy('name')->setOrderDir('desc');

        self::assertSame('desc', $request->getOrderDir());
        self::assertSame('desc', $request->toArray()['orderDir']);

        $request->setOrderDir(null);

        self::assertSame('asc', $request->getOrderDir());
        self::assertNull($request->toArray()['orderDir']);
    }

    public function testUnknownOrderByFallsBackToDescending(): void
    {
        self::assertSame('desc', (new GetScenesRequest())->setOrderBy('unknown')->getOrderDir());
    }
}
