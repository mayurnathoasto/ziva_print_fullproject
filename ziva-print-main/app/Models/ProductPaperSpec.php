<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPaperSpec extends Model
{
    protected $fillable = [
        'product_id',
        'gsm',
        'paper_type',
        'imposition',
        'pages_or_sides',
        'finishing_cost_per_pc',
        'sheet_size',
        'notes',
    ];

    protected $casts = [
        'gsm'                    => 'integer',
        'imposition'             => 'integer',
        'pages_or_sides'         => 'integer',
        'finishing_cost_per_pc'  => 'float',
    ];

    /**
     * The product this spec belongs to.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate how many sheets are needed for a given quantity.
     *
     * Formula:
     *   sheets_per_product = ceil(pages_or_sides / imposition)
     *   raw_sheets = quantity × sheets_per_product
     *
     * @param int $quantity  Number of final products ordered
     * @return int           Raw sheets needed (before wastage)
     */
    public function rawSheetsFor(int $quantity): int
    {
        $sheetsPerProduct = (int) ceil($this->pages_or_sides / $this->imposition);
        return $quantity * $sheetsPerProduct;
    }

    /**
     * Get the paper cost key for PricingSetting lookup.
     * e.g. gsm=300 → 'paper_cost_300gsm'
     */
    public function paperCostKey(): string
    {
        return "paper_cost_{$this->gsm}gsm";
    }
}
