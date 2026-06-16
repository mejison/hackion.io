<?php

namespace App\Actions\Laboratory;

use App\Models\LaboratoryInstance;
use App\Services\LaboratoryService;
use Exception;
use Illuminate\Support\Str;

class ResetInstance
{
    /**
     * Redeploy laboratory instance
     *
     * @throws Exception
     */
    public function __invoke(LaboratoryInstance $instance): array
    {
        $virtualMachineService = resolve(LaboratoryService::class);
        $response = $virtualMachineService->redeploy(
            username: $instance->user->username,
            challenge: $instance->laboratory->challenge_id,
            stackName: $instance->stack_name
        );

        if (empty($response['ChallengeMachineIPAddress'])) {
            throw new Exception(__('messages.error_refreshing_vm'));
        }

        $instance->update([
            'stack_name' => $response['stackName'],
            'ip_address' => $response['ChallengeMachineIPAddress'],
            'usertxt_flag' => $response['UserFlag'],
            'roottxt_flag' => $response['RootFlag'],
            'deadline_at' => now()->addHour(),
        ]);

        return [$instance->fresh(), $response['connection']];
    }
}
