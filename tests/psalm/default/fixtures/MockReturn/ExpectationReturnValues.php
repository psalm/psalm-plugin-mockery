<?php // Return values and closures can be passed to an expectation

namespace MockReturn\ExpectationReturnValues;

use Mockery;
use Mockery\Expectation;

use function Psalm\Testing\assertType;

interface User
{
    public function getName(): string;
}

$mock = Mockery::mock(User::class);

assertType('Expectation', $mock->allows()->getName()->andReturns('first', 'second'));
assertType('Expectation', $mock->allows()->getName()->andReturnUsing(static fn(): string => 'name'));
