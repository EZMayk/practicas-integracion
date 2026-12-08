<?php

namespace App\Events;

use DateTimeImmutable;

final class SolicitudCreada
{
    public function __construct(
        public readonly int $solicitudId,
        public readonly DateTimeImmutable $fecha,
        public readonly string $correlationId,
    ) {}
}
