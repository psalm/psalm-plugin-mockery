<?php // A mock of an object has the class of the object, unless Mockery can't extend that class

namespace MockReturn\ObjectMocking;

use ArrayObject;
use Mockery;
use Mockery\MockInterface;

use function Psalm\Testing\assertType;

/** @api */
class Clock
{
    public function now(): int
    {
        return 1;
    }
}

interface Resettable
{
}

final class Counter
{
}

enum Status
{
    case Active;
}

/** @param ArrayObject<int, string> $names */
function test(Clock $clock, Clock&Resettable $both, ?Clock $maybe, ArrayObject $names): void
{
    assertType('MockInterface&Clock', Mockery::mock(new Clock()));
    assertType('MockInterface&Clock', Mockery::mock($clock)->makePartial());
    assertType('MockInterface&Clock', Mockery::spy($clock, ['now' => 2]));
    assertType('MockInterface&Clock&Resettable', Mockery::mock($both));
    assertType('MockInterface&ArrayObject<int, string>', Mockery::mock($names));
    echo Mockery::mock(new Clock())->makePartial()->now();

    assertType('MockInterface', Mockery::mock(new Counter()));
    assertType('MockInterface', Mockery::mock(Status::Active));
    assertType('MockInterface', Mockery::spy(static fn(): int => 1));
    assertType('MockInterface', Mockery::mock($maybe));
}
