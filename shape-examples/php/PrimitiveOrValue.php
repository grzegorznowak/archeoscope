<?php

/**
 * PrimitiveOrValue — Does the type carry the meaning, or is it a raw primitive?
 *
 * Look for: magic strings and integers, booleans that encode a state, a
 *   money amount, phone number, or identifier passed as a primitive, and
 *   validation repeated at call sites. A primitive at an API or storage
 *   edge is not this shape.
 *
 * Archetype, not a program: placeholder namespaces, comment bodies, nothing to run.
 */

// ANTI — raw primitives carry the language in comments and validation
namespace App\Orders;

final class Order
{
    public function __construct(
        public string $status,   // "new" | "paid" | "shipped"
        public int $totalCents,  // currency? rounding?
        public string $phone,    // format? country?
    ) {}
}

// POSITIVE — each type names the term and holds its invariant
namespace App\Orders;

enum OrderStatus: string
{
    case New = 'new';
    case Paid = 'paid';
    case Shipped = 'shipped';
}

final class Money
{
    public function __construct(
        private int $cents,
        private string $currency,
    ) {
        // invariant: valid currency; non-negative cents
    }
}

final class PhoneNumber
{
    public function __construct(private string $value)
    {
        // invariant: normalized format; country code
    }
}

final class Order
{
    public function __construct(
        public OrderStatus $status,
        public Money $total,
        public PhoneNumber $phone,
    ) {}
}
