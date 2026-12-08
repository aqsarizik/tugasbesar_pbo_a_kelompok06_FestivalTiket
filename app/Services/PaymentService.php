<?php

namespace App\Services;

use App\Models\Payment;
use App\Contracts\PaymentProcessorInterface;
use App\Services\Payments\BankTransferPaymentProcessor;
use App\Services\Payments\EWalletPaymentProcessor;

class PaymentService
{
    protected PaymentProcessorInterface $bankTransfer;
    protected PaymentProcessorInterface $eWallet;

    public function __construct(
        BankTransferPaymentProcessor $bankTransfer,
        EWalletPaymentProcessor $eWallet
    ) {
        $this->bankTransfer = $bankTransfer;
        $this->eWallet = $eWallet;
    }

    public function process(Payment $payment): bool
    {
        if ($payment->payment_method === 'bank_transfer') {
            return $this->bankTransfer->process($payment);
        }

        if ($payment->payment_method === 'e_wallet') {
            return $this->eWallet->process($payment);
        }

        return false;
    }
}
