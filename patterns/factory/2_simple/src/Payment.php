<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Simple;

interface Payment
{
    public function pay(int $amount): string;
}
