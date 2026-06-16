<?php

namespace App\Console\Commands;

use App\Models\LaboratoryInstance;
use App\Services\LaboratoryService;
use Illuminate\Console\Command;

class DeleteExpiredLaboratoryInstances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-expired-laboratory-instances';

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
        LaboratoryInstance::query()->where('deadline_at', '<=', now())->each(function (LaboratoryInstance $instance) use
        (
            $laboratoryService
        ) {
            $laboratoryService->delete(
                stackName: $instance->stack_name
            );
        });
    }
}
