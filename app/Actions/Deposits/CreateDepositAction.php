<?php

namespace App\Actions\Deposits;

use App\Enums\Deposits\DepositPurposeEnum;
use App\Enums\Deposits\DepositStatusEnum;
use App\Enums\Deposits\InteracDepositInfoEnum;
use App\Models\Deposit;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateDepositAction
{
    public function execute(User $user, array $data, DepositPurposeEnum $purpose): Deposit
    {
        $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id']);
        $method = Str::lower(trim($paymentMethod->name));
        $reference = 'DEP-'.Str::upper(Str::uuid()->toString());

        $instructions = match ($method) {
            'interac' => [
                'email' => InteracDepositInfoEnum::EMAIL->value,
                'message' => $reference,
                'security_question' => InteracDepositInfoEnum::SECURITY_QUESTION->value,
                'security_question_optional' => true,
                'security_answer' => InteracDepositInfoEnum::SECURITY_ANSWER->value,
                'security_answer_optional' => true,
            ],
            default => throw ValidationException::withMessages([
                'payment_method_id' => ['Cette méthode de paiement n’est pas encore prise en charge.'],
            ]),
        };

        return Deposit::create([
            'user_id' => $user->id,
            'payment_method_id' => $paymentMethod->id,
            'deposit_reference' => $reference,
            'amount' => $data['amount'],
            'purpose' => $purpose,
            'status' => DepositStatusEnum::PENDING,
            'metadata' => [
                'method' => $method,
                'currency' => 'CAD',
                'instructions' => $instructions,
            ],
        ])->load('paymentMethod');
    }
}
