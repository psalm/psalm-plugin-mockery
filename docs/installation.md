# Installation

The short version is in the [README](../README.md#installation).

## Analyse your tests

Psalm only checks the files in `<projectFiles>`. `psalm --init` does not add `autoload-dev` directories such as `tests`, so add it yourself:

```xml
<projectFiles>
    <directory name="src" />
    <directory name="tests" />
    <ignoreFiles>
        <directory name="vendor" />
    </ignoreFiles>
</projectFiles>
```

## Enable by hand on Psalm 7

Psalm does not enable the plugin by itself in two cases:

* `mockery/mockery` is installed only as a dependency of another package.
* Your config has `loadLibraryPlugins="false"`.

Then run `vendor/bin/psalm-plugin enable psalm/plugin-mockery`, or add this inside `<psalm>`:

```xml
<plugins>
    <pluginClass class="Psalm\MockeryPlugin\Plugin"/>
</plugins>
```

## Messages from `psalm-plugin enable`

* `Cannot find Psalm config`: there is no `psalm.xml`. Create one with `vendor/bin/psalm --init`, add your tests directory and run the command again.
* `Plugin already enabled`: there is nothing to do. On Psalm 7 you see this when your root `composer.json` requires `mockery/mockery`.

## Versions

| Plugin | PHP | Psalm | Mockery |
|---|---|---|---|
| 1.4.0 | 8.2+ | 7.49+ | 1.x |
| 1.3.0 to 1.3.4 | 8.1+ | 7 | 1.x |
| 1.2.1 | 8.1+ | 5, 6, 7 | 1.x |
| 1.2.0 | 8.1+ | 5, 6 | 1.x |
| 1.0.0 to 1.1.0 | 7.4 to 8.2 | 5 | 1.x |

Older releases are on [Packagist](https://packagist.org/packages/psalm/plugin-mockery).

Since 1.3.2 the plugin does not require Mockery, so install `mockery/mockery` yourself.
