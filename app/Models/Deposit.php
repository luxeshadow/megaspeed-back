<?php

namespace App\Models;

use App\Enums\Deposits\DepositPurposeEnum;
use App\Enums\Deposits\DepositStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'payment_method_id', 'deposit_reference', 'payment_method_reference', 'amount', 'purpose', 'metadata', 'status', 'completed_at'])]
class Deposit extends Model
{
    use SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'payment_method_id' => 'integer',
            'amount' => 'decimal:2',
            'purpose' => DepositPurposeEnum::class,
            'status' => DepositStatusEnum::class,
            'metadata' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<PaymentMethod, $this>
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class)->withTrashed();
    }

    /**
     * @return HasOne<Transfer, $this>
     */
    public function transfer(): HasOne
    {
        return $this->hasOne(Transfer::class)->withTrashed();
    }
}
