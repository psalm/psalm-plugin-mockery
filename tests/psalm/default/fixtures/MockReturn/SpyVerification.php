<?php // Calls on a spy can be verified, and shouldIgnoreMissing() keeps the mocked class

namespace MockReturn\SpyVerification;

use Mockery;
use Mockery\VerificationDirector;

use function Psalm\Testing\assertType;

interface User
{
    public function rename(string $name): void;
}

function save(User $_user): void
{
}

save(Mockery::mock(User::class)->shouldIgnoreMissing());

$spy = Mockery::spy(User::class);

assertType('VerificationDirector', $spy->shouldHaveReceived('rename'));
assertType('VerificationDirector', $spy->shouldHaveReceived('rename', ['Ann'])->with('Ann')->once());
$spy->shouldHaveReceived('rename')->withArgs(static fn(string $name): bool => $name !== '')->atLeast()->times(2);
$spy->shouldHaveReceived()->rename('Ann');
$spy->shouldNotHaveReceived('rename', ['Bob']);
$spy->shouldNotHaveReceived()->rename('Bob');

$closure = Mockery::spy(static fn(): int => 1);
$closure->shouldHaveBeenCalled()->once();
$closure->shouldNotHaveBeenCalled(['Bob']);
