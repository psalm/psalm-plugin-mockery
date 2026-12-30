<?php // An expectation has its own methods, and getMock() returns the mock

namespace MockReturn\ExpectationIsNotTheMock;

use Mockery;
use Mockery\ExpectationInterface;
use Mockery\MockInterface;

use function Psalm\Testing\assertType;

interface Query
{
    public function with(int $limit): int;

    public function times(string $unit): string;
}

function expectOnce(ExpectationInterface $expectation): void
{
    $expectation->once();
}

$query = Mockery::mock(Query::class);

$query->shouldReceive('into')->with('articles', ['id'])->times(2)->andReturn(1);
$query->shouldNotReceive('into')->with('articles');
expectOnce($query->shouldReceive('into'));

assertType('MockInterface&Query', $query->shouldReceive('into')->with('articles')->once()->getMock());
assertType('MockInterface&Query', $query->shouldReceive('a')->shouldReceive('b')->shouldNotReceive('c')->getMock());
assertType('MockInterface&Query', $query->allows('into')->andReturns(1)->getMock());
assertType('MockInterface&Query', $query->expects('into')->with('articles')->getMock());
