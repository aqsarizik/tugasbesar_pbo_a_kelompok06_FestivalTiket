<?php

namespace App\Contracts;

use App\Models\Payment;

interface PaymentProcessorInterface
{
    public function process(Payment $payment): bool;
}
