<?php

/**
 * UnitOrSeam — Is the boundary a technical unit, or a language seam?
 *
 * Look for: a namespace named after a deployment unit, a team, or a
 *   repository folder that holds terms from several business outcomes.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — the deployment unit is treated as the context
namespace App\OrderService;

final class SalesOrder { /* ... */ }
final class FulfillmentOrder { /* ... */ }

final class OrderService
{
    public function accept(SalesOrder $order): void { /* ... */ }
    public function dispatch(FulfillmentOrder $order): void { /* ... */ }
}

// POSITIVE — the language locates the seam; the unit aligns later
namespace App\Sales;

final class Order { /* sales meaning */ }

final class AcceptOrder
{
    public function handle(Order $order): void { /* ... */ }
}

namespace App\Fulfillment;

final class Order { /* fulfillment meaning */ }

final class DispatchOrder
{
    public function handle(Order $order): void { /* ... */ }
}
