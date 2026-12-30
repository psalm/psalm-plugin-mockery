<?php

namespace Psalm\MockeryPlugin;

use SimpleXMLElement;
use Psalm\Plugin\PluginEntryPointInterface;
use Psalm\Plugin\PluginFileReads;
use Psalm\Plugin\PluginFileReadsInterface;
use Psalm\Plugin\RegistrationInterface;

// trial of the ecosystem diff on a pull request from a fork, not for merging
final class Plugin implements PluginEntryPointInterface, PluginFileReadsInterface
{
    #[\Override]
    public function getFileReads(?SimpleXMLElement $config = null): PluginFileReads
    {
        return PluginFileReads::only([]);
    }

    #[\Override]
    public function __invoke(RegistrationInterface $registration, ?SimpleXMLElement $config = null): void
    {
        $registration->addStubFile(__DIR__ . '/stubs/common/Mockery.phpstub');

        // Mockery 1.6.13 corrected the docblocks of these methods
        if (VersionUtils::packageVersionIs('mockery/mockery', '<', '1.6.13')) {
            $registration->addStubFile(__DIR__ . '/stubs/before-1.6.13/SpyVerification.phpstub');
        }

        $this->loadPhpUnitIntegration($registration);

        require_once __DIR__ . '/Hooks/MockReturnTypeUpdater.php';
        $registration->registerHooksFromClass(Hooks\MockReturnTypeUpdater::class);
    }

    private function loadPhpUnitIntegration(RegistrationInterface $registration): void
    {
        // Mockery doesn't do any funny stuff with trait aliases since v1.4
        if (VersionUtils::packageVersionIs('mockery/mockery', '>=', '1.4')) {
            return;
        }

        if (
            class_exists('PHPUnit_Framework_TestCase')
            || (class_exists('\PHPUnit\Runner\Version')
                && version_compare(\PHPUnit\Runner\Version::id(), '8.0.0', '<')
            )
        ) {
            $registration->addStubFile(__DIR__ . '/stubs/before-1.4/AssertPostConditionsV7.phpstub');
        } elseif (
            class_exists('\PHPUnit\Runner\Version')
            && version_compare(\PHPUnit\Runner\Version::id(), '8.0.0', '>=')
        ) {
            $registration->addStubFile(__DIR__ . '/stubs/before-1.4/AssertPostConditionsV8.phpstub');
        }
    }
}
