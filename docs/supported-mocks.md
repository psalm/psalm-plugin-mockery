# Supported mocks

The examples use these types:

```php
<?php

interface Mailer
{
    public function send(string $to): bool;

    public function close(): void;
}

interface Logger
{
    public function log(string $line): void;
}

class Clock
{
    public function __construct(private int $now = 0) {}

    public function now(): int
    {
        return $this->now;
    }
}

function notify(Mailer $mailer): void {}

function record(Logger $logger): void {}

function tick(Clock $clock): void {}
```

## Mock forms

`Mockery::mock()` and `Mockery::spy()` read the class from their first argument. Each of these mocks has the type `MockInterface` and `Mailer` or `Clock`:

```php
notify(Mockery::mock(Mailer::class));
notify(Mockery::spy(Mailer::class));
notify(Mockery::mock('Mailer'));
notify(Mockery::mock(Mailer::class, ['send' => true]));
notify(Mockery::mock(Mailer::class, function (Mockery\MockInterface $mock): void {
    $mock->shouldReceive('send');
}));
notify(Mockery::mock(Mailer::class)->shouldIgnoreMissing());
notify(Mockery::mock(Mailer::class)->shouldReceive('send')->getMock());

tick(Mockery::mock(Clock::class, [5]));
tick(Mockery::mock(Clock::class)->makePartial());
tick(Mockery::mock(Clock::class . '[now]', [5]));
tick(Mockery::mock('Clock[now]'));
```

The `alias:` and `overload:` forms have the same type. Mockery creates the class itself, so the real `Clock` must not be loaded yet, for example in a separate test process:

```php
tick(Mockery::mock('alias:Clock')); // or 'overload:Clock'
```

## Expectation styles

```php
$mailer = Mockery::mock(Mailer::class);
$mailer->allows('send')->with('a')->andReturns(true);
$mailer->allows()->send('b')->andReturns(true);
$mailer->shouldReceive('send')->andReturnUsing(fn (string $to): bool => true);
$mailer->shouldReceive('send')->andThrow(new RuntimeException());
$mailer->shouldReceive('send')->andReturn(true)->shouldReceive('close');
notify($mailer->allows(['send' => true]));

$mailer = Mockery::mock(Mailer::class);
$mailer->shouldReceive('send')->once()->with('a')->andReturn(true);
$mailer->shouldReceive('send')->times(2)->with('b')->andReturn(true);
$mailer->expects('send')->with('c')->andReturns(true);
$mailer->expects()->send('d')->andReturns(true);
$mailer->send('a');
$mailer->send('b');
$mailer->send('b');
$mailer->send('c');
$mailer->send('d');

$mailer = Mockery::mock(Mailer::class);
$mailer->shouldNotReceive('send');

$spy = Mockery::spy(Mailer::class);
$spy->send('a');
$spy->shouldHaveReceived('send')->with('a')->once();
$spy->shouldNotHaveReceived('send', ['b']);
```

## Properties

When a test sets expectations on a mock in a property and also uses it as the mocked class, declare the property as `Mailer&MockInterface`. Psalm does not take the type of a property from the assignment in `setUp()`.

```php
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

final class SignupTest extends TestCase
{
    private Mailer&MockInterface $mailer;

    #[\Override]
    protected function setUp(): void
    {
        $this->mailer = Mockery::mock(Mailer::class);
    }

    public function testSend(): void
    {
        $this->mailer->shouldReceive('send');
        notify($this->mailer);
    }
}
```

If the native type has to stay `Mailer`, put the intersection in a docblock:

```php
/** @var Mailer&MockInterface */
private Mailer $mailer;
```

If another tool needs `@var Mailer|MockInterface`, keep it and add `@psalm-var` below it:

```php
/**
 * @var Mailer|MockInterface
 * @psalm-var Mailer&MockInterface
 */
private $mailer;
```

Other declarations give errors. This is what Psalm reports at errorLevel 1 when a test calls `shouldReceive()`, `allows()` and `expects()` on the property and passes it to `notify()`:

| Declared type | Issues | Why |
| --- | --- | --- |
| none | `MissingPropertyType`, `MixedMethodCall` on the three calls, `MixedArgument` on `notify()` | Psalm does not know the type |
| `Mailer` | `UndefinedInterfaceMethod` on the three calls (`UndefinedMethod` if `Mailer` is a class) | The property may hold a real `Mailer`, so `shouldReceive()` may crash |
| `MockInterface` | `InvalidArgument` on `notify()` | The type does not say which class is mocked |
| `Mailer\|MockInterface` | `PossiblyUndefinedMethod` on the three calls, `PossiblyInvalidArgument` on `notify()`, only at errorLevel 3 and stricter | The type accepts either one but does not promise both |

## Limits

### More than one type

Only the first argument counts, so `Mockery::mock(Mailer::class, Logger::class)` is a `Mailer` but not a `Logger`. The string `'Mailer, Logger'` is read as one class name, which is neither. Declare the type yourself:

```php
use Mockery\MockInterface;

/** @var Mailer&Logger&MockInterface $both */
$both = Mockery::mock(Mailer::class, Logger::class);
notify($both);
record($both);
```

### Class not written in the call

`Mockery::mock($object)`, `Mockery::mock($className)`, `Mockery::namedMock()` and `Mockery::getContainer()->mock()` stay a plain `MockInterface`. Write `Mailer::class` in a `mock()` call where you can, or declare the type:

```php
use Mockery\MockInterface;

/** @var Mailer&MockInterface $named */
$named = Mockery::namedMock('NamedMailer', Mailer::class);
notify($named);
```

### `shouldReceive()->send()`

This form reports `InvalidMethodCall`. Use `shouldReceive('send')` or `allows()->send()`:

```php
$mailer = Mockery::mock(Mailer::class);

$mailer->shouldReceive()->send('a')->andReturn(true); // InvalidMethodCall
$mailer->shouldReceive('send')->with('a')->andReturn(true);
$mailer->allows()->send('a')->andReturns(true);
```

### Not checked

Psalm does not report a wrong method name in an expectation, or a return value of the wrong type:

```php
$mailer = Mockery::mock(Mailer::class);

$mailer->shouldReceive('sned');
$mailer->allows('sned');
$mailer->expects()->sned('a');
$mailer->shouldReceive('send')->andReturn('yes');
```

### Mockery before 1.6.13

Older releases describe some of their methods less precisely, so correct code can give errors:

* The result of `shouldIgnoreMissing()` may lose the mocked class. Call it in a separate statement and pass the variable.
* `with()`, `once()` and other calls after `shouldHaveReceived('send')` may give `MixedMethodCall` or `UndefinedInterfaceMethod`.
* Mockery 1.3.3 and older: the second argument of `shouldNotHaveReceived()` gives `InvalidArgument`.

Mockery 1.6.13 and newer do not have these problems.
