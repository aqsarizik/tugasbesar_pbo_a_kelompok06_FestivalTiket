<?php

namespace App\Exceptions;

class TicketQuotaExceededException extends FestivalException
{
    protected int $requested;
    protected int $available;

    public function __construct(int $requested, int $available)
    {
        $this->requested = $requested;
        $this->available = $available;

        parent::__construct(
            "Jumlah tiket yang diminta ({$requested}) melebihi kuota tersedia ({$available})."
        );
    }

    public function getRequested(): int
    {
        return $this->requested;
    }

    public function getAvailable(): int
    {
        return $this->available;
    }
}
