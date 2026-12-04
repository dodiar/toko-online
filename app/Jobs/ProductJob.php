<?php

namespace App\Jobs;

use App\Imports\ProductImport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProductJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $categoryId, public string $path) {}

    public function handle(): void
    {
        Excel::import(new ProductImport($this->categoryId), $this->path, 'local');
        Log::info('Impor produk selesai.', ['file' => $this->path]);
        Storage::disk('local')->delete($this->path);
    }
}
