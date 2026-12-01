<?php

namespace App\Services;

use App\Models\AutomationRule;
use App\Models\Order;

class AutomationRuleEngine
{
    /**
     * Auto-assign a courier to the order based on the first matching active rule,
     * unless a courier has already been set manually.
     */
    public function apply(Order $order): void
    {
        if ($order->courier_id) {
            return;
        }

        $rules = AutomationRule::query()
            ->where('is_active', true)
            ->where('action', 'assign_courier')
            ->whereNotNull('courier_id')
            ->orderBy('id')
            ->get();

        foreach ($rules as $rule) {
            if ($this->matches($rule, $order)) {
                $order->update(['courier_id' => $rule->courier_id]);

                return;
            }
        }
    }

    private function matches(AutomationRule $rule, Order $order): bool
    {
        $orderValue = match ($rule->field) {
            'weight' => $order->total_weight_kg,
            default => null,
        };

        if ($orderValue === null) {
            return false;
        }

        return match ($rule->operator) {
            '>' => $orderValue > $rule->value,
            '<' => $orderValue < $rule->value,
            '>=' => $orderValue >= $rule->value,
            '<=' => $orderValue <= $rule->value,
            '=' => (float) $orderValue === (float) $rule->value,
            default => false,
        };
    }
}
