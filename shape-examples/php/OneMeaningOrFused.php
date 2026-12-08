<?php

/**
 * OneMeaningOrFused — Does one term carry one meaning?
 *
 * Look for: a union type or two same-named properties, and one method
 *   that reads both meanings.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — one namespace, one term, two meanings, one rule
namespace App\Orders;

final class Order
{
    public function __construct(
        public SalesOrder|FulfillmentOrder $order, // two meanings
    ) {}

    public function salesTotal(): Money { /* sales policy */ }
    public function fulfillmentCost(): Money { /* fulfillment policy */ }
}

final class OrderTotal
{
    public function total(Order $order): Money
    {
        return $order->salesTotal()->add($order->fulfillmentCost()); // two policies
    }
}

// POSITIVE — one meaning per namespace; translation at the edge
namespace App\Sales;

final class Order
{
    public function __construct(public SalesOrder $order) {}
}

namespace App\Fulfillment;

final class Order
{
    public function __construct(public FulfillmentOrder $order) {}
}

namespace App\Fulfillment\Boundary;

final class SalesOrderTranslator
{
    public function translate(SalesOrder $order): FulfillmentOrder
    {
        return new FulfillmentOrder(/* mapped fields */);
    }
}
