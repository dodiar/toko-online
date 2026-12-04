<?php

namespace App\Jobs;

use App\Imports\ProductImport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class MarketplaceJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $categoryId, public string $username) {}

    public function handle(): void
    {
        $rows = Http::withToken(config('services.marketplace.token'))->timeout(30)->retry(2, 500)
            ->get(config('services.marketplace.url'), ['username' => $this->username])->throw()->json('data');
        $import = new ProductImport($this->categoryId);
        Validator::make(['data' => $rows], ['data' => 'required|array|max:1000'])->validate();
        DB::transaction(function () use ($rows, $import) {
            foreach ($rows as $row) {
                $import->model(Validator::make($row, $import->rules())->validate());
            }
        });
    }
}
