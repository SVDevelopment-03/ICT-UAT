<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Delegation;

class DeactivateExpiredDelegations extends Command
{
    protected $signature = 'delegation:deactivate-expired';

    protected $description = 'Deactivate expired delegations automatically';

    // public function handle()
    // {
    //     Delegation::where('is_active', true)
    //         ->where('end_date', '<', now())
    //         ->update([
    //             'is_active' => false
    //         ]);

    //     $this->info('Expired delegations deactivated');

    //     return Command::SUCCESS;
    // }

    public function handle()
    {
        Delegation::where('is_active', true)
            ->whereDate('end_date', '<', now()->toDateString())
            ->update([
                'is_active' => false
            ]);

        $this->info('Expired delegations deactivated');

        return Command::SUCCESS;
    }
}
