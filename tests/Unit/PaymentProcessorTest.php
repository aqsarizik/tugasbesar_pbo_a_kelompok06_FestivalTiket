<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Payment;
use App\Services\Payments\BankTransferPaymentProcessor;
use App\Services\Payments\EWalletPaymentProcessor;

class PaymentProcessorTest extends TestCase
{
    public function test_bank_transfer_processor_accepts_bank_transfer(): void
    {
        $payment = new Payment([
            'payment_method' => 'bank_transfer',
        ]);

        $processor = new BankTransferPaymentProcessor();

        $this->assertTrue($processor->process($payment));
    }

    public function test_ewallet_processor_accepts_ewallet(): void
    {
        $payment = new Payment([
            'payment_method' => 'e_wallet',
        ]);

        $processor = new EWalletPaymentProcessor();

        $this->assertTrue($processor->process($payment));
    }

    public function test_bank_transfer_processor_rejects_ewallet(): void
    {
        $payment = new Payment([
            'payment_method' => 'e_wallet',
        ]);

        $processor = new BankTransferPaymentProcessor();

        $this->assertFalse($processor->process($payment));
    }
}
