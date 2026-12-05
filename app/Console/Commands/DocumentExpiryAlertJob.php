<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DocumentExpiryAlertJob extends Command
{
    protected $signature = 'documents:expire-alert';
    protected $description = 'Send alerts for documents expiring within 30 days';

    public function handle(): int
    {
        $thirtyDaysFromNow = Carbon::now()->addDays(30);
        $expiringDocs = DB::table('supplier_documents')
            ->where('expiry_date', '<=', $thirtyDaysFromNow)
            ->where('expiry_date', '>=', Carbon::now())
            ->get();

        foreach ($expiringDocs as $doc) {
            \Log::info("Document expiry alert: {$doc->document_type} for supplier {$doc->supplier_id} expires on {$doc->expiry_date}");
        }

        $this->info("Found {$expiringDocs->count()} document(s) expiring within 30 days.");
        return self::SUCCESS;
    }
}
