<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class OrderValidationPipeline
{
    /**
     * @param list<OrderValidationRule> $rules
     */
    public function __construct(
        private readonly array $rules,
    ) {
    }

    /**
     * @return list<string>
     */
    public function validate(Order $order): array
    {
        $errors = [];

        foreach ($this->rules as $rule) {
            $error = $rule->validate($order);

            if ($error !== null) {
                $errors[] = $error;
            }
        }

        return $errors;
    }
}
