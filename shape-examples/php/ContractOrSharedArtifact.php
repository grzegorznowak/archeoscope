<?php

/**
 * ContractOrSharedArtifact — Is the integration an explicit contract?
 *
 * Look for: two contexts writing one table, a shared package with no
 *   versioned contract and no named owner, or a contract whose callers
 *   must know storage or SQL. A jointly governed and compatibility-tested
 *   Shared Kernel is not the anti.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — two contexts write one table; no contract owner, no direction
namespace App\Sales;

final class OrderRepository
{
    public function save(Order $order): void
    {
        $this->db->upsert('orders', $order->toArray());
    }
}

namespace App\Fulfillment;

final class FulfillmentRepository
{
    public function save(Fulfillment $fulfillment): void
    {
        $this->db->update('orders', $fulfillment->toArray()); // same row
    }
}

// POSITIVE — one contract at the edge; each context owns its model
namespace App\Sales;

interface OrderAccepted
{
    public function orderId(): string;
    public function acceptedAt(): \DateTimeImmutable;
}

namespace App\Fulfillment;

final class AcceptedOrderListener
{
    public function handle(\App\Sales\OrderAccepted $event): void
    {
        // translate the contract into the fulfillment model
    }
}
