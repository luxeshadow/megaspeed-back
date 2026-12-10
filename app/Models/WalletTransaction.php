<?php

namespace App\Models;

use App\Enums\WalletTransactions\WalletTransactionDirectionEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['wallet_id', 'reference', 'type', 'direction', 'amount', 'balance_before', 'balance_after'])]
class WalletTransaction extends Model
{
    use SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wallet_id' => 'integer',
            'type' => WalletTransactionTypeEnum::class,
            'direction' => WalletTransactionDirectionEnum::class,
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Wallet, $this>
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
