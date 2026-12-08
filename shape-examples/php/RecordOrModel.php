<?php

/**
 * RecordOrModel — Is the object a record, or does it carry the rule?
 *
 * Look for: accessors only, a service that computes the model's total,
 *   and a method that reads another object's data more than its own.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — the model is a record; the rule lives in a service
namespace App\Orders;

final class Order
{
    public function __construct(
        public array $lines = [],
        public string $status = 'new',
    ) {}
}

final class OrderService
{
    public function total(Order $order): Money
    {
        $total = 0;
        foreach ($order->lines as $line) {
            $total += $line['price'] * $line['qty'];
        }

        return new Money($total);
    }
}

// POSITIVE — the model owns its invariants; the service coordinates
namespace App\Orders;

final class Order
{
    public function __construct(
        private array $lines,
        private OrderStatus $status,
    ) {}

    public function total(): Money
    {
        $total = 0;
        foreach ($this->lines as $line) {
            $total += $line->net();
        }

        return new Money($total);
    }

    public function accept(): void
    {
        // invariant: only a new order can be accepted
    }
}

final class AcceptOrder
{
    public function __construct(private OrderRepository $orders) {}

    public function handle(Order $order): void
    {
        $order->accept();
        $this->orders->save($order);
    }
}
