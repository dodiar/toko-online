<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductImport implements ToModel, WithHeadingRow, WithValidation
{
    public function __construct(private int $categoryId) {}

    public function model(array $row): Product
    {
        // A stable slug makes retries update the same imported product.
        return Product::updateOrCreate(
            ['slug' => 'import-'.$this->categoryId.'-'.hash('sha256', $row['name'])],
            ['category_id' => $this->categoryId, 'name' => $row['name'], 'description' => $row['description'], 'price' => $row['price'], 'weight' => $row['weight'], 'status' => true],
        );
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100', 'description' => 'required|string|max:10000',
            'price' => 'required|integer|min:1|max:1000000000', 'weight' => 'required|integer|min:1|max:1000000',
        ];
    }
}
