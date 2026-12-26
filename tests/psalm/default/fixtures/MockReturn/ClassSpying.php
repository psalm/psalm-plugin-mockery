<?php // Class spying is recognized

namespace MockReturn\ClassSpying;

use Mockery;

/** @psalm-immutable */
interface User
{
}

/** @psalm-pure */
function foo(User $user): User
{
    return $user;
}

$_user = foo(Mockery::spy(User::class));
