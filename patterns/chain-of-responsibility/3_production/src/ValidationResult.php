<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

final class ValidationResult
{
    /**
     * @param list<ValidationViolation> $violations
     */
    private function __construct(
        private readonly array $violations,
    ) {
    }

    public static function valid(): self
    {
        return new self([]);
    }

    /**
     * @param list<ValidationViolation> $violations
     */
    public static function invalid(array $violations): self
    {
        return new self($violations);
    }

    public function isValid(): bool
    {
        return $this->violations === [];
    }

    /**
     * @return list<ValidationViolation>
     */
    public function violations(): array
    {
        return $this->violations;
    }
}
