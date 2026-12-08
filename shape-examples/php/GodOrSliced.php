<?php

/**
 * GodOrSliced — Is one object one responsibility, or all responsibilities?
 *
 * Look for: a class with many unrelated public methods, referenced by
 *   most modules, that changes again with every unrelated feature. Size
 *   alone is not the property.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — one class carries unrelated responsibilities
namespace App\Orders;

final class OrderManager
{
    public function accept(Order $order): void { /* ... */ }
    public function reserveStock(Order $order): void { /* ... */ }
    public function invoice(Order $order): void { /* ... */ }
    public function ship(Order $order): void { /* ... */ }
    public function refund(Order $order): void { /* ... */ }
    public function report(): array { /* ... */ }
}

// POSITIVE — responsibilities are sliced; each class has one reason to change
namespace App\Orders;

final class AcceptOrder
{
    public function handle(Order $order): void { /* ... */ }
}

namespace App\Inventory;

final class ReserveStock
{
    public function handle(Order $order): void { /* ... */ }
}

namespace App\Billing;

final class InvoiceOrder
{
    public function handle(Order $order): void { /* ... */ }
}

namespace App\Shipping;

final class ShipOrder
{
    public function handle(Order $order): void { /* ... */ }
}
