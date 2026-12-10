<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['referrer_id', 'referred_user_id', 'status', 'reward_amount', 'reward_currency', 'wallet_transaction_id', 'rewarded_by', 'rewarded_at'])]
class Referral extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'referrer_id' => 'integer',
            'referred_user_id' => 'integer',
            'wallet_transaction_id' => 'integer',
            'rewarded_by' => 'integer',
            'reward_amount' => 'decimal:2',
            'rewarded_at' => 'datetime',
        ];
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referredUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function rewardedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rewarded_by');
    }

    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class);
    }
}
