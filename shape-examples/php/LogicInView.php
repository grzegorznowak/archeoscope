<?php

/**
 * LogicInView — Does the view decide, or does it render a decision made elsewhere?
 *
 * Look for: totals, discounts, eligibility, or status computed in a
 *   template; the same rule copied into each surface.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — business rules in the view layer
/** @var array<int, array<string, mixed>> $orders */
?>
<h1>Orders</h1>
<?php foreach ($orders as $order): ?>
    <?php
        $total = 0;
        foreach ($order['lines'] as $line) {
            $total += $line['price'] * $line['qty'];
            if ($line['qty'] > 10) {
                $total -= $line['price'] * $line['qty'] * 0.1; // volume discount
            }
        }
        $priority = $total > 1000; // routing policy
    ?>
    <tr>
        <td><?= $order['id'] ?></td>
        <td><?= $total ?></td>
        <td><?= $priority ? 'priority' : 'standard' ?></td>
    </tr>
<?php endforeach; ?>

<?php
// POSITIVE — the rule stays in the domain and application layer
namespace App\Orders\Application;

final class OrderSummary
{
    public function __construct(
        public readonly string $id,
        public readonly Money $total,
        public readonly string $status,
    ) {}
}

final class ListOrders
{
    public function __construct(private OrderRepository $orders) {}

    /** @return OrderSummary[] */
    public function handle(): array
    {
        return array_map(
            fn (Order $order) => new OrderSummary(
                $order->id(),
                $order->total()->afterVolumeDiscount(),
                $order->priorityStatus(),
            ),
            $this->orders->all(),
        );
    }
}

// POSITIVE — the template only renders the prepared model
/** @var App\Orders\Application\OrderSummary[] $orders */
?>
<h1>Orders</h1>
<?php foreach ($orders as $order): ?>
    <tr>
        <td><?= $order->id ?></td>
        <td><?= $order->total->format() ?></td>
        <td><?= $order->status ?></td>
    </tr>
<?php endforeach; ?>
