<?php

/**
 * SliceOrRewrite — Is the change incremental?
 *
 * Look for: a big-bang replacement, a new model and a new store with no
 *   adapter, and team changes before the contexts are visible.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — big-bang rewrite; new model, new store, no adapter
namespace App\Orders\New;

final class OrderService
{
    public function accept(Order $order): void
    {
        // new database, new model, old code retired on release day
    }
}

// POSITIVE — ACL first, one slice, the system stays green
namespace App\Orders\New;

interface OrderPort
{
    public function accept(Order $order): void;
}

final class AcceptOrder
{
    public function __construct(private OrderPort $legacy) {}

    public function handle(Order $order): void
    {
        $this->legacy->accept($order);
    }
}

namespace App\Orders\Legacy;

final class LegacyOrderAdapter implements \App\Orders\New\OrderPort
{
    public function accept(\App\Orders\New\Order $order): void
    {
        // translate the local model to the legacy call
    }
}
