<?php // Expectations can be set on mocked instances

namespace MockReturn\ExpectationsOnMockedInstances;

use Mockery;

/** @psalm-immutable */
interface User
{
    /** @psalm-pure */
    public function getName(): string;
}

$user = Mockery::mock(User::class);
$user
    ->shouldReceive('getName')->andReturn('feek')
    ->shouldReceive('foo')->andReturnNull();
