<?php

/**
 * OneTruthOrCopies — Is there one writer and one source per fact?
 *
 * Look for: two repositories writing one column, one rule reimplemented
 *   in two contexts, or one column carrying two lifecycles. A read
 *   replica or a published projection is a derived view, not a second
 *   writer.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — two writers, no authoritative source
namespace App\Sales;

final class OrderRepository
{
    public function updateTotal(string $orderId, Money $total): void
    {
        $this->db->update('orders', ['total' => $total], ['id' => $orderId]);
    }
}

namespace App\Billing;

final class InvoiceRepository
{
    public function updateTotal(string $orderId, Money $total): void
    {
        $this->db->update('orders', ['total' => $total], ['id' => $orderId]); // same column
    }
}

// POSITIVE — one writer, one source; the other side derives
namespace App\Sales;

final class OrderTotal
{
    public function __construct(private OrderRepository $orders) {}

    public function update(string $orderId, Money $total): void
    {
        $this->orders->updateTotal($orderId, $total); // sole writer
    }
}

namespace App\Billing;

final class InvoiceTotal
{
    public function __construct(private OrderTotalReader $orders) {}

    public function for(string $orderId): Money
    {
        return $this->orders->total($orderId); // derived read
    }
}
