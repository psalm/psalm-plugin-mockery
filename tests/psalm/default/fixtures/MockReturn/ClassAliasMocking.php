<?php // A name made by class_alias() is mocked as the class behind it

namespace MockReturn\ClassAliasMocking;

use Mockery;
use Mockery\MockInterface;

use function Psalm\Testing\assertType;

interface User
{
    public function getName(): string;
}

class_alias(User::class, 'MockReturn\ClassAliasMocking\OldUser');

assertType('MockInterface&User', Mockery::mock(OldUser::class));
assertType('MockInterface&User', Mockery::mock(OldUser::class . '[getName]'));
assertType('MockInterface&User', Mockery::mock('MockReturn\ClassAliasMocking\OldUser')->makePartial());
assertType('MockInterface&User', Mockery::spy('\MockReturn\ClassAliasMocking\OldUser[getName]'));

echo Mockery::mock(OldUser::class)->getName();
