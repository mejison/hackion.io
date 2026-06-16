<?php

namespace App\Console\Commands;

use App\Models\LaboratoryInstance;
use App\Services\LaboratoryService;
use Illuminate\Console\Command;

class StopAnonymousLaboratoryInstances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:stop-anonymous-laboratory-instances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(LaboratoryService $laboratoryService)
    {
        $runningInstances = $laboratoryService->getRunning();
        foreach ($runningInstances as $runningInstance) {
            if (LaboratoryInstance::query()->active()->where('stack_name', $runningInstance)->exists()) {
                continue;
            }

            $laboratoryService->delete(
                stackName: $runningInstance
            );
        }
    }
}
