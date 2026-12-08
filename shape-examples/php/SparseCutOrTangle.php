<?php

/**
 * SparseCutOrTangle — Do dependencies point one way?
 *
 * Look for: cyclic imports or calls, direct instantiation across a
 *   boundary, event order that only runtime reveals, and shared mutable
 *   state.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — cyclic dependencies; the runtime order is hidden
namespace App\Sales;

final class OrderService
{
    public function accept(Order $order): void
    {
        (new \App\Fulfillment\FulfillmentService())->reserve($order);
    }
}

namespace App\Fulfillment;

final class FulfillmentService
{
    public function reserve(Order $order): void
    {
        (new \App\Sales\OrderService())->recalculate($order); // cycle
    }
}

// POSITIVE — one-way dependency through a contract
namespace App\Sales;

interface OrderAccepted
{
    public function orderId(): string;
}

final class OrderService
{
    public function __construct(private OrderAcceptedPublisher $publisher) {}

    public function accept(Order $order): void
    {
        $this->publisher->publish(new OrderAcceptedEvent($order->id()));
    }
}

namespace App\Fulfillment;

final class AcceptedOrderListener
{
    public function handle(\App\Sales\OrderAccepted $event): void
    {
        // no call back into Sales
    }
}
