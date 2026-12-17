<?php

namespace Flowly\Content\CommonTest\Request;

use Flowly\Content\Request\GetSceneRequest;
use Flowly\Content\Request\GetScenesLandingRequest;
use Flowly\Content\Request\GetScenesRequest;
use Flowly\Content\Request\GetSceneSuggestRequest;
use PHPUnit\Framework\TestCase;

/**
 * toArray() feeds the query string, so keys, order and values must match exactly.
 *
 * @covers \Flowly\Content\Request\GetSceneRequest
 * @covers \Flowly\Content\Request\GetScenesLandingRequest
 * @covers \Flowly\Content\Request\GetScenesRequest
 * @covers \Flowly\Content\Request\GetSceneSuggestRequest
 * @covers \Flowly\Content\Request\Part\LicensorTrait
 * @covers \Flowly\Content\Request\Part\LinksTrait
 * @covers \Flowly\Content\Request\Part\OrderTrait
 * @covers \Flowly\Content\Request\Part\ResolutionTrait
 * @covers \Flowly\Content\Request\Part\TranslatableTrait
 */
class ToArrayTest extends TestCase
{
    private const SCENE_ID = '9fe133b0-daf3-49ab-a1db-dec10d038458';

    private const GET_SCENE = [
        'imageResolution' => 1080,
        'videoResolution' => 1080,
        'language' => null,
    ];

    private const GET_SCENES = [
        'categories' => [],
        'categoriesExclude' => [],
        'actors' => [],
        'offset' => 0,
        'limit' => 25,
        'rating' => '>=1.0 <=10.0',
        'search' => null,
        'orderBy' => 'added',
        'orderDir' => 'desc',
        'links' => false,
        'videoResolution' => 1080,
        'imageResolution' => 1080,
        'licensor' => null,
        'language' => null,
    ];

    private const GET_SCENES_LANDING = [
        'blockSize' => 25,
        'blacklistedIncluded' => false,
        'orderBy' => 'added',
        'orderDir' => 'desc',
        'links' => false,
        'videoResolution' => 1080,
        'imageResolution' => 1080,
        'licensor' => null,
        'language' => null,
    ];

    private const GET_SCENE_SUGGEST = [
        'minCount' => 0,
        'limit' => 25,
        'orderBy' => 'added',
        'orderDir' => 'desc',
        'links' => false,
        'videoResolution' => 1080,
        'imageResolution' => 1080,
        'language' => null,
    ];

    /**
     * @dataProvider provideRequests
     *
     * @param GetSceneRequest|GetScenesRequest|GetScenesLandingRequest|GetSceneSuggestRequest $request
     */
    public function testToArray(object $request, array $expected): void
    {
        self::assertSame($expected, $request->toArray());
    }

    public static function provideRequests(): iterable
    {
        yield 'GetSceneRequest defaults' => [new GetSceneRequest(self::SCENE_ID), self::GET_SCENE];
        yield 'GetSceneRequest modified' => [
            (new GetSceneRequest(self::SCENE_ID))->setImageResolution(360)->setVideoResolution(480)->setLanguage('de'),
            ['imageResolution' => 360, 'videoResolution' => 480, 'language' => 'de'],
        ];

        yield 'GetScenesRequest defaults' => [new GetScenesRequest(), self::GET_SCENES];
        yield 'GetScenesRequest modified' => [
            (new GetScenesRequest())
                ->setCategories([1, 2])
                ->setActors([3])
                ->setOffset(50)
                ->setRating('>=1.0 <=4')
                ->setSearch('beach')
                ->setOrderBy('rating')
                ->setLicensor('acme'),
            array_merge(self::GET_SCENES, [
                'categories' => [1, 2],
                'actors' => [3],
                'offset' => 50,
                'rating' => '>=1.0 <=4',
                'search' => 'beach',
                'orderBy' => 'rating',
                'licensor' => 'acme',
            ]),
        ];

        yield 'GetScenesLandingRequest defaults' => [new GetScenesLandingRequest(), self::GET_SCENES_LANDING];
        yield 'GetScenesLandingRequest modified' => [
            (new GetScenesLandingRequest())->setBlockSize(10)->setBlacklistedIncluded(true)->setLinks(true),
            array_merge(self::GET_SCENES_LANDING, ['blockSize' => 10, 'blacklistedIncluded' => true, 'links' => true]),
        ];

        yield 'GetSceneSuggestRequest defaults' => [new GetSceneSuggestRequest(self::SCENE_ID), self::GET_SCENE_SUGGEST];
        yield 'GetSceneSuggestRequest modified' => [
            (new GetSceneSuggestRequest(self::SCENE_ID))->setMinCount(2)->setLimit(128)->setOrderDir('asc'),
            array_merge(self::GET_SCENE_SUGGEST, ['minCount' => 2, 'limit' => 128, 'orderDir' => 'asc']),
        ];
    }
}
