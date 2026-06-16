<?php

namespace App\Actions\Laboratory;

use App\Models\Laboratory;
use App\Models\LaboratoryInstance;
use App\Models\User;
use App\Services\LaboratoryService;
use Exception;

class CreateInstance
{
    /**
     * Create laboratory instance for a user
     *
     * @throws Exception
     */
    public function __invoke(Laboratory $laboratory, User $user): array
    {
        $virtualMachineService = resolve(LaboratoryService::class);
        $response = $virtualMachineService->create(
            username: $user->username,
            challenge: $laboratory->challenge_id
        );

        if (empty($response['ChallengeMachineIPAddress'])) {
            throw new Exception(__('messages.error_creating_vm'));
        }

        $instance = LaboratoryInstance::create([
            'laboratory_id' => $laboratory->id,
            'user_id' => $user->id,
            'stack_name' => $response['stackName'],
            'ip_address' => $response['ChallengeMachineIPAddress'],
            'usertxt_flag' => $response['UserFlag'],
            'roottxt_flag' => $response['RootFlag'],
            'deadline_at' => now()->addHour(),
        ]);

        return [$instance, $response['connection']];
    }
}
