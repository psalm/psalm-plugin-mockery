<?php // New style stubbing

namespace MockReturn\NewStyleStubbing;

use Mockery;

/** @psalm-immutable */
interface User
{
    /** @psalm-pure */
    public function doThings(): int;
}

function f(): int
{
    $mock = Mockery::mock(User::class);
    $mock->allows()->doThings()->andReturns(1);
    return $mock->doThings();
}
