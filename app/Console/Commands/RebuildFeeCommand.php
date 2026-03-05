<?php

namespace App\Console\Commands;

use App\Services\FeeService;
use Illuminate\Console\Command;

class RebuildFeeCommand extends Command
{
    protected $signature = 'marketplace:rebuild-fee';

    protected $description = 'Rebuild fee untuk semua order valid (confirmed/completed)';

    public function handle()
    {
        $this->info('Memulai rebuild fee untuk order valid...');

        $feeService = new FeeService();
        $result = $feeService->rebuildAllValidOrders();

        $this->info("Total dicek: {$result['checked']}");
        $this->info("Total diupdate: {$result['updated']}");

        if ($result['updated'] > 0) {
            $this->info('Rebuild fee selesai.');
        } else {
            $this->info('Semua fee sudah sesuai.');
        }

        return Command::SUCCESS;
    }
}
