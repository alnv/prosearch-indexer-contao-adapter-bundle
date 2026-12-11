<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Migration;

use Alnv\ProSearchIndexerContaoAdapterBundle\Migration\AnalyticsModuleMigration;
use PHPUnit\Framework\TestCase;

final class AnalyticsModuleMigrationTest extends TestCase
{
    public function testOldModulesBecomeAnalyticsOnce(): void
    {
        $this->assertSame(['article', 'searchanalytics', 'searchcredentials'], AnalyticsModuleMigration::renameModules(['article', 'searchdashboard', 'searchcredentials', 'embeddings']));
        $this->assertSame(['searchanalytics'], AnalyticsModuleMigration::renameModules(['embeddings']));
        $this->assertSame(['searchanalytics', 'indices'], AnalyticsModuleMigration::renameModules(['searchanalytics', 'searchdashboard', 'indices']));
        $this->assertSame(['article'], AnalyticsModuleMigration::renameModules(['article']));
        $this->assertSame(['searchcredentials', 'searchanalytics'], AnalyticsModuleMigration::renameModules(['searchcredentials', 'prosearchwallet', 'embeddings']));
    }
}
