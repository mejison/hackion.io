<?php

namespace App\Actions\Laboratory;

use App\Models\LaboratoryInstance;
use App\Services\LaboratoryService;
use Exception;

class DestroyInstance
{
    /**
     * Delete laboratory instance
     *
     * @throws Exception
     */
    public function __invoke(LaboratoryInstance $instance): void
    {
        $virtualMachineService = resolve(LaboratoryService::class);
        $virtualMachineService->delete(
            stackName: $instance->stack_name
        );

        $instance->delete();
    }
}
