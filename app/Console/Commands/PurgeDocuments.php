<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeDocuments extends Command
{
    protected $signature = 'documents:purge';

    protected $description = 'Hapus foto identitas penyewa 30 hari setelah sewa selesai';

    public function handle(): void
    {
        $docs = Document::where('category', 'identitas')
            ->whereHas('booking', fn ($b) => $b->where('status', 'selesai')
                ->whereDate('end_date', '<=', now()->subDays(Document::PURGE_DAYS)))
            ->get();

        foreach ($docs as $doc) {
            Storage::delete($doc->path);
            $doc->delete();
        }

        $this->info($docs->count().' berkas identitas dihapus.');
    }
}
