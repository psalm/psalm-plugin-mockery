<p align="center">
  <a href="https://psalm.dev"><img src="https://raw.githubusercontent.com/psalm/psalm.dev/master/assets/images/logo.svg" alt="Psalm" height="64" align="middle"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://github.com/mockery/mockery"><img src="https://avatars.githubusercontent.com/u/19197437?v=4" alt="Mockery" height="64" align="middle"></a>
</p>

<h1 align="center">Mockery plugin for Psalm</h1>

<p align="center">
  <a href="https://packagist.org/packages/psalm/plugin-mockery"><img src="https://img.shields.io/packagist/v/psalm/plugin-mockery.svg" alt="Packagist version"></a>
  <a href="https://packagist.org/packages/psalm/plugin-mockery"><img src="https://img.shields.io/packagist/dt/psalm/plugin-mockery.svg" alt="Packagist downloads"></a>
  <a href="https://shepherd.dev/github/psalm/psalm-plugin-mockery"><img src="https://shepherd.dev/github/psalm/psalm-plugin-mockery/coverage.svg" alt="Type coverage"></a>
  <a href="https://github.com/psalm/psalm-plugin-mockery/actions/workflows/ci.yml?query=branch%3Amaster"><img src="https://github.com/psalm/psalm-plugin-mockery/actions/workflows/ci.yml/badge.svg?branch=master" alt="CI"></a>
</p>

This plugin tells [Psalm](https://psalm.dev) that a [Mockery](https://github.com/mockery/mockery) mock is also an instance of the class it mocks. Your tests can pass mocks to typed code without false positives.

## Example

```php
<?php

interface Mailer
{
    public function send(string $to): bool;
}

final class Signup
{
    public function __construct(Mailer $mailer) {}
}

$mailer = Mockery::mock(Mailer::class);
$mailer->shouldReceive('send')->once();

$signup = new Signup($mailer);
$mailer->sned('jane@example.com');
```

Without the plugin, Psalm reports:

```text
tests/Example.php:16:22:error - InvalidArgument: Argument 1 of Signup::__construct expects Mailer, but Mockery\MockInterface provided
tests/Example.php:17:10:error - UndefinedInterfaceMethod: Method Mockery\MockInterface::sned does not exist
```

With the plugin:

```text
tests/Example.php:17:10:error - UndefinedInterfaceMethod: Method (Mockery\MockInterface&Mailer)::sned does not exist
```

The `InvalidArgument` was a false positive, and it is gone. The typo `sned` is a real mistake, reported both times.

## What the plugin adds

* A mock or spy can be used as a typed argument or property.
* You can call the methods of the mocked class on it.
* Psalm understands `allows()->send()` and `expects()->send()`.
* It also understands `allows([...])` and `andReturn()->shouldReceive()`.

## Installation

**Psalm 7:** nothing to install. The plugin ships with Psalm and is enabled when your root `composer.json` requires `mockery/mockery` (see [`loadLibraryPlugins`](https://psalm.dev/docs/running_psalm/configuration/#loadlibraryplugins)).

**Psalm 6 and older:** with a `psalm.xml` already in place, run:

```bash
composer require --dev psalm/plugin-mockery
vendor/bin/psalm-plugin enable psalm/plugin-mockery
```

In both cases, your tests directory must be in [`<projectFiles>`](docs/installation.md#analyse-your-tests).

## Documentation

* [Installation](docs/installation.md): the tests directory, enabling by hand, versions.
* [Supported mocks](docs/supported-mocks.md): mock forms, expectation styles and limits.
