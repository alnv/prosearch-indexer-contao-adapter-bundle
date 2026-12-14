<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Cron;

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

class DeleteIndices
{
    public function __construct(private IndexMaintenance $maintenance, private bool $enabled)
    {
    }

    public function __invoke(string $scope = ''): void
    {
        $this->maintenance->run($scope, $this->enabled, States::DELETE);
    }
}