<?php

namespace App\Models;

use Database\Factories\ServiceCostFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

/**
 * @property-read string $formatted_price
 */
class ServiceCost extends Model
{
    /** @use HasFactory<ServiceCostFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
        ];
    }

    public function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): string => Number::format($this->price, locale: 'hu').' Ft',
        );
    }
}
