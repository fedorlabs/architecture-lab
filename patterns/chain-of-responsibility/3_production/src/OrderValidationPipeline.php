<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

final class OrderValidationPipeline
{
    /**
     * @param list<OrderValidationRule> $rules
     */
    public function __construct(
        private readonly array $rules,
        private readonly FailurePolicy $failure_policy,
    ) {
    }

    public function validate(Order $order): ValidationResult
    {
        $violations = [];

        foreach ($this->rules as $rule) {
            $violation = $rule->validate($order);

            if ($violation === null) {
                continue;
            }

            $violations[] = $violation;

            if ($this->failure_policy === FailurePolicy::StopOnFirst) {
                return ValidationResult::invalid($violations);
            }
        }

        if ($violations === []) {
            return ValidationResult::valid();
        }

        return ValidationResult::invalid($violations);
    }
}
