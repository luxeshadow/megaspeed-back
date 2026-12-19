<?php

namespace App\Providers;

use App\Models\Country;
use App\Models\Deposit;
use App\Models\ExchangeRate;
use App\Models\Operator;
use App\Models\PaymentMethod;
use App\Models\Recipient;
use App\Models\RecipientAccount;
use App\Models\Referral;
use App\Models\Transfer;
use App\Models\Wallet;
use App\Policies\Countries\CountryPolicy;
use App\Policies\Deposits\DepositPolicy;
use App\Policies\ExchangeRates\ExchangeRatePolicy;
use App\Policies\Operators\OperatorPolicy;
use App\Policies\PaymentMethods\PaymentMethodPolicy;
use App\Policies\RecipientAccounts\RecipientAccountPolicy;
use App\Policies\Recipients\RecipientPolicy;
use App\Policies\Referrals\ReferralPolicy;
use App\Policies\Transfers\TransferPolicy;
use App\Policies\Wallets\WalletPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::policy(Wallet::class, WalletPolicy::class);
        Gate::policy(Recipient::class, RecipientPolicy::class);
        Gate::policy(RecipientAccount::class, RecipientAccountPolicy::class);
        Gate::policy(Referral::class, ReferralPolicy::class);
        Gate::policy(Transfer::class, TransferPolicy::class);
        Gate::policy(Country::class, CountryPolicy::class);
        Gate::policy(Deposit::class, DepositPolicy::class);
        Gate::policy(ExchangeRate::class, ExchangeRatePolicy::class);
        Gate::policy(Operator::class, OperatorPolicy::class);
        Gate::policy(PaymentMethod::class, PaymentMethodPolicy::class);
    }
}
