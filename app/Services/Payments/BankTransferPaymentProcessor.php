<?php

namespace App\Services\Payments;

use App\Contracts\PaymentProcessorInterface;
use App\Models\Payment;

class BankTransferPaymentProcessor implements PaymentProcessorInterface
{
    public function process(Payment $payment): bool
    {
        return $payment->payment_method === 'bank_transfer';
    }
}
