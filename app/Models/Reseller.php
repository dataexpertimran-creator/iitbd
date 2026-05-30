<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reseller extends Model
{
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'opening_balance',
        'commission_percentage',
        'primary_user_id',
        'address',
        'status',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
    ];

    public function topUps(): HasMany
    {
        return $this->hasMany(TopUp::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    public function primaryUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'primary_user_id');
    }

    public function getTotalInvoicesAttribute()
    {
        return $this->topUps()->where('status', 'Completed')->count();
    }

    public function getTotalLedgerAttribute()
    {
        return $this->opening_balance + $this->commissions()->where('status', 'Approved')->sum('amount');
    }
}