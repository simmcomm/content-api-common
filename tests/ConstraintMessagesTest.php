<?php

namespace Flowly\Content\CommonTest;

use Flowly\Content\Request\GetSceneRequest;
use Flowly\Content\Request\GetScenesLandingRequest;
use Flowly\Content\Request\GetScenesRequest;
use Flowly\Content\Request\GetSceneSuggestRequest;
use Flowly\Content\Request\PostRatingRequest;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Constraint messages are part of the public API (they are returned to API clients verbatim).
 *
 * @author Ivan Pepelko <ivan.pepelko@gmail.com>
 *
 * @covers \Flowly\Content\Request\GetSceneRequest
 * @covers \Flowly\Content\Request\GetScenesLandingRequest
 * @covers \Flowly\Content\Request\GetScenesRequest
 * @covers \Flowly\Content\Request\GetSceneSuggestRequest
 * @covers \Flowly\Content\Request\PostRatingRequest
 * @covers \Flowly\Content\Request\Part\OrderTrait
 * @covers \Flowly\Content\Request\Part\ResolutionTrait
 */
class ConstraintMessagesTest extends TestCase
{
    private const UUID = '9fe133b0-daf3-49ab-a1db-dec10d038458';

    private static ?ValidatorInterface $validator = null;

    /**
     * @dataProvider provideValidRequests
     */
    public function testValidRequestHasNoViolations(object $request): void
    {
        self::assertSame([], self::violations($request));
    }

    public static function provideValidRequests(): iterable
    {
        yield 'GetSceneRequest' => [new GetSceneRequest(self::UUID)];
        yield 'GetScenesRequest defaults' => [new GetScenesRequest()];
        yield 'GetScenesRequest lower bounds' => [
            (new GetScenesRequest())->setCategories([1])->setCategoriesExclude([2])->setActors([3])->setOffset(0)->setLimit(1),
        ];
        yield 'GetScenesLandingRequest min block size' => [(new GetScenesLandingRequest())->setBlockSize(1)];
        yield 'GetScenesLandingRequest max block size' => [(new GetScenesLandingRequest())->setBlockSize(30)];
        yield 'GetScenesLandingRequest other choices' => [
            (new GetScenesLandingRequest())->setOrderBy('rating')->setOrderDir('asc')->setVideoResolution(360)->setImageResolution(640),
        ];
        yield 'GetSceneSuggestRequest' => [(new GetSceneSuggestRequest(self::UUID))->setMinCount(0)->setLimit(1)];
        yield 'PostRatingRequest min rating' => [new PostRatingRequest('scene', 'user', 'content', 1)];
        yield 'PostRatingRequest max rating' => [new PostRatingRequest('actor', 'user', 'content', 5)];
    }

    /**
     * @dataProvider provideInvalidRequests
     *
     * @param array<string, string> $expected property path => message
     */
    public function testInvalidRequestMessages(object $request, array $expected): void
    {
        ksort($expected);

        self::assertSame($expected, self::violations($request));
    }

    public static function provideInvalidRequests(): iterable
    {
        yield 'GetSceneRequest' => [
            new GetSceneRequest('abc'),
            ['id' => "Parameter 'id' must be valid uuid."],
        ];

        // traits (order, resolution) are covered here, no need to repeat them for every request
        yield 'GetScenesLandingRequest' => [
            (new GetScenesLandingRequest())
                ->setBlockSize(31)
                ->setOrderBy('negative')
                ->setOrderDir('ass')
                ->setVideoResolution(1024)
                ->setImageResolution(1024),
            [
                'blockSize' => "Query parameter 'blockSize' must be in range from 1 to 30.",
                'orderBy' => 'Query parameter \'orderBy\' must be one of "added", "duration", "name", "usage", "rating", \'"negative"\' given.',
                'orderDir' => 'Query parameter \'orderDir\' must be one of "asc", "desc", \'"ass"\' given.',
                'videoResolution' => "Query parameter 'videoResolution' must be one of 1080, 720, 480, 360, '1024' given.",
                'imageResolution' => "Query parameter 'imageResolution' must be one of 1080, 720, 640, 480, 360, '1024' given.",
            ],
        ];

        yield 'GetScenesLandingRequest block size below range' => [
            (new GetScenesLandingRequest())->setBlockSize(0),
            ['blockSize' => "Query parameter 'blockSize' must be in range from 1 to 30."],
        ];

        yield 'GetScenesRequest' => [
            (new GetScenesRequest())
                ->setCategories([123, 'abc'])
                ->setCategoriesExclude(['abc', 123])
                ->setActors(['abc', 123])
                ->setOffset(-1)
                ->setLimit(0),
            [
                'categories[1]' => "Query parameter 'categories' must contain only integer values.",
                'categoriesExclude[0]' => "Query parameter 'categoriesExclude' must contain only integer values.",
                'actors[0]' => "Query parameter 'actors' must contain only integer values.",
                'offset' => "Query parameter 'offset' must be positive or 0.",
                'limit' => "Query parameter 'limit' must be positive.",
            ],
        ];

        yield 'GetSceneSuggestRequest' => [
            (new GetSceneSuggestRequest('123'))->setMinCount(-1)->setLimit(-1),
            [
                'id' => "Parameter 'id' must be valid uuid.",
                'minCount' => "Query parameter 'minCount' must be positive or 0.",
                'limit' => "Query parameter 'limit' must be positive.",
            ],
        ];

        yield 'PostRatingRequest rating too low' => [
            new PostRatingRequest('nothing', '123', '123', 0),
            [
                'type' => 'Parameter \'type\' must be one of "scene", "actor", \'"nothing"\' given.',
                'rating' => "Parameter 'rating' must >= 1.",
            ],
        ];

        yield 'PostRatingRequest rating too high' => [
            new PostRatingRequest('scene', '123', '123', 6),
            ['rating' => "Parameter 'rating' must be <= 5."],
        ];
    }

    /**
     * @return array<string, string> property path => message, sorted by path
     */
    private static function violations(object $request): array
    {
        $messages = [];

        foreach (self::validator()->validate($request) as $violation) {
            self::assertArrayNotHasKey($violation->getPropertyPath(), $messages, 'one violation per property expected');
            $messages[$violation->getPropertyPath()] = (string) $violation->getMessage();
        }

        ksort($messages);

        return $messages;
    }

    private static function validator(): ValidatorInterface
    {
        if (self::$validator !== null) {
            return self::$validator;
        }

        $builder = Validation::createValidatorBuilder();

        if (method_exists($builder, 'enableAttributeMapping')) {
            // symfony/validator 6.4
            $builder->enableAttributeMapping();
        } else {
            // symfony/validator 5.4
            $builder->enableAnnotationMapping(true);
        }

        // docblock annotations are only read through the doctrine reader
        return self::$validator = $builder->addDefaultDoctrineAnnotationReader()->getValidator();
    }
}
