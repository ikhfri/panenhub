<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Full URL of the image, whether it is an uploaded file or an external URL.
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => $this->isExternal()
            ? $this->image_path
            : asset('storage/'.$this->image_path));
    }

    public function isExternal(): bool
    {
        return Str::startsWith($this->image_path, ['http://', 'https://']);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
