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

A property typed only as `MockInterface` loses the mocked class. Use an intersection type:

```php
use Mockery\MockInterface;

final class SignupTest
{
    private Mailer&MockInterface $mailer;

    public function __construct()
    {
        $this->mailer = Mockery::mock(Mailer::class);
    }

    public function testSend(): void
    {
        $this->mailer->allows()->send('a')->andReturns(true);
        notify($this->mailer);
    }
}
```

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

### Old Mockery releases

Mockery 1.3.1 gives extra errors, for example on `andReturns()` after `allows()->send()`. Upgrade Mockery: 1.6 does not have this problem.
