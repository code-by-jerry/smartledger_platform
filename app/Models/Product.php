<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock_qty' => 'decimal:2',
        'low_stock_alert' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeOwnedBy($query, ?int $userId = null)
    {
        $user = $userId ? User::find($userId) : auth()->user();
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->business_id) {
            return $query->where(function ($q) use ($user) {
                $q->where('business_id', $user->business_id)
                    ->orWhere(fn ($sub) => $sub->whereNull('business_id')->where('user_id', $user->id));
            });
        }

        return $query->where('user_id', $user->id);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock_qty <= (float) $this->low_stock_alert;
    }
}
