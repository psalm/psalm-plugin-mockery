<?php // New style mocking

namespace MockReturn\NewStyleMocking;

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
    $mock->expects()->doThings()->andReturns(1);
    return $mock->doThings();
}
