<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Cron;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

final class SynchronizeIndices
{
    public function __construct(private IndexMaintenance $maintenance, private bool $enabled)
    {
    }

    public function __invoke(string $scope = ''): void
    {
        $this->maintenance->run($scope, $this->enabled, States::ACTIVE);
    }
}