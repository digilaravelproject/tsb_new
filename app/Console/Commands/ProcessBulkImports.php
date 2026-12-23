<?php

namespace App\Console\Commands;

use App\Models\BulkImportJob;
use App\Services\ProductBulkImportService;
use Illuminate\Console\Command;

class ProcessBulkImports extends Command
{
    protected $signature = 'products:process-bulk-imports {--limit=25 : Maximum rows to process per run}';

    protected $description = 'Process queued bulk product import jobs in the background';

    public function handle(ProductBulkImportService $importer): int
    {
        $limit = max(1, (int) $this->option('limit'));
        $processed = 0;

        $jobs = BulkImportJob::query()
            ->whereIn('status', ['pending', 'processing'])
            ->orderBy('id')
            ->get();

        foreach ($jobs as $job) {
            while ($processed < $limit && in_array($job->status, ['pending', 'processing'], true)) {
                $job = $importer->processNextRow($job);
                $processed++;
            }
        }

        if ($processed > 0) {
            $this->info("Processed {$processed} bulk import row(s).");
        }

        return self::SUCCESS;
    }
}
