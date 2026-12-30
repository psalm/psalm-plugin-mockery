<?php // Defined method mocking sets proper intersection return type

namespace MockReturn\DefinedMethodMocking;

use Mockery;

/** @psalm-immutable */
abstract class User
{
    /**
     * @return void
     * @psalm-capabilities read-props
     */
    public function someMethod()
    {
    }
}

$user = Mockery::mock('MockReturn\DefinedMethodMocking\User[someMethod]', []);

// error: DocblockTypeContradiction "Docblock-defined type Mockery\MockInterface&MockReturn\DefinedMethodMocking\User for $user is never array<array-key, mixed>"
if (is_array($user)) {
}
