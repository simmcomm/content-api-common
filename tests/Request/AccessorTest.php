<?php

namespace Flowly\Content\CommonTest\Request;

use Flowly\Content\Request\GetSceneRequest;
use Flowly\Content\Request\GetScenesLandingRequest;
use Flowly\Content\Request\GetScenesRequest;
use Flowly\Content\Request\GetSceneSuggestRequest;
use Flowly\Content\Request\PostRatingRequest;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use RuntimeException;

/**
 * Every setter must be fluent and its getter must return the value that was set.
 *
 * @covers \Flowly\Content\Request\GetSceneRequest
 * @covers \Flowly\Content\Request\GetScenesLandingRequest
 * @covers \Flowly\Content\Request\GetScenesRequest
 * @covers \Flowly\Content\Request\GetSceneSuggestRequest
 * @covers \Flowly\Content\Request\PostRatingRequest
 * @covers \Flowly\Content\Request\Part\LicensorTrait
 * @covers \Flowly\Content\Request\Part\LinksTrait
 * @covers \Flowly\Content\Request\Part\OrderTrait
 * @covers \Flowly\Content\Request\Part\ResolutionTrait
 * @covers \Flowly\Content\Request\Part\TranslatableTrait
 */
class AccessorTest extends TestCase
{
    /**
     * @dataProvider provideAccessors
     */
    public function testSetterIsFluentAndGetterReturnsNewValue(object $request, ReflectionMethod $setter, ReflectionMethod $getter): void
    {
        $before = $getter->invoke($request);
        $value = self::sampleValue($setter, $before);

        self::assertNotSame($before, $value, 'sample value must differ from the current one');
        self::assertSame($request, $setter->invoke($request, $value), "{$setter->getName()}() must return \$this");
        self::assertSame($value, $getter->invoke($request));
    }

    public static function provideAccessors(): iterable
    {
        $requests = [
            new GetSceneRequest('9fe133b0-daf3-49ab-a1db-dec10d038458'),
            new GetScenesLandingRequest(),
            new GetScenesRequest(),
            new GetSceneSuggestRequest('6e3410f5-f698-488f-87a5-79eba974e756'),
            new PostRatingRequest('scene', 'user', 'content', 3),
        ];

        foreach ($requests as $request) {
            $class = new ReflectionClass($request);

            foreach ($class->getMethods(ReflectionMethod::IS_PUBLIC) as $setter) {
                if (strpos($setter->getName(), 'set') !== 0) {
                    continue;
                }

                $property = substr($setter->getName(), 3);
                $getter = $class->hasMethod("get$property") ? $class->getMethod("get$property") : $class->getMethod("is$property");

                yield "{$class->getShortName()}::{$setter->getName()}" => [$request, $setter, $getter];
            }
        }
    }

    /**
     * @param mixed $current
     *
     * @return mixed
     */
    private static function sampleValue(ReflectionMethod $setter, $current)
    {
        $type = $setter->getParameters()[0]->getType();
        assert($type instanceof ReflectionNamedType);

        switch ($type->getName()) {
            case 'string':
                return 'sample';
            case 'int':
                return 7;
            case 'bool':
                return !$current;
            case 'array':
                return [3, 5, 8];
        }

        throw new RuntimeException("Unexpected setter type {$type->getName()}");
    }
}
