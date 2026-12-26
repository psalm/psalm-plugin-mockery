<?php // Overload class mocking is recognized

namespace MockReturn\OverloadClassMocking;

use Mockery;
use Mockery\MockInterface;

use function Psalm\Testing\assertType;

/** @psalm-immutable */
final class User
{
}

$user = Mockery::mock('overload:MockReturn\OverloadClassMocking\User');
assertType('MockInterface&User', $user);
$_user = $user->shouldReceive('someMethod');
