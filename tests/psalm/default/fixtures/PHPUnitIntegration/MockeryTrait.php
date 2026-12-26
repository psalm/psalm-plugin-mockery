<?php // Mockery trait does not cause Psalm to throw fatal error

namespace PHPUnitIntegration\MockeryTrait;

use Mockery;
use PHPUnit\Framework\TestCase;

/** @psalm-suppress PropertyNotSetInConstructor */
final class MyTestCase extends TestCase
{
    use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;

    /**
     * @return void
     * @psalm-capabilities read-props
     */
    public function testSomething()
    {
    }
}
