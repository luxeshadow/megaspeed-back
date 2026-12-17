<?php

namespace App\Models;

use App\Enums\Transfers\TransferFundingMethodEnum;
use App\Enums\Transfers\TransferStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['sender_id', 'recipient_account_id', 'deposit_id', 'transfer_reference', 'funding_method', 'send_amount', 'source_currency', 'execution_method', 'execution_method_reference', 'receive_amount', 'transfer_rate', 'destination_currency', 'status'])]
class Transfer extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::saving(function (Transfer $transfer): void {
            if (! $transfer->exists || $transfer->isDirty('status')) {
                $transfer->status_updated_at = now();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sender_id' => 'integer',
            'recipient_account_id' => 'integer',
            'deposit_id' => 'integer',
            'funding_method' => TransferFundingMethodEnum::class,
            'status' => TransferStatusEnum::class,
            'status_updated_at' => 'datetime',
            'send_amount' => 'decimal:2',
            'receive_amount' => 'decimal:2',
            'transfer_rate' => 'decimal:6',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * @return BelongsTo<RecipientAccount, $this>
     */
    public function recipientAccount(): BelongsTo
    {
        return $this->belongsTo(RecipientAccount::class);
    }

    /**
     * @return BelongsTo<Deposit, $this>
     */
    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class)->withTrashed();
    }
}
