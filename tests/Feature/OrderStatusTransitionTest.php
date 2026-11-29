<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use Tests\TestCase;

class OrderStatusTransitionTest extends TestCase
{
    public function test_pending_payment_can_only_transition_to_cancelled(): void
    {
        $this->assertTrue(OrderStatus::PendingPayment->canTransitionTo(OrderStatus::Cancelled));
        $this->assertFalse(OrderStatus::PendingPayment->canTransitionTo(OrderStatus::Delivered));
        $this->assertFalse(OrderStatus::PendingPayment->canTransitionTo(OrderStatus::Paid));
    }

    public function test_paid_allows_processing_cancelled_and_refunded(): void
    {
        $this->assertSame(
            [OrderStatus::Processing, OrderStatus::Cancelled, OrderStatus::Refunded],
            OrderStatus::Paid->allowedTransitions(),
        );
    }

    public function test_shipped_allows_delivered_and_refunded_only(): void
    {
        $this->assertTrue(OrderStatus::Shipped->canTransitionTo(OrderStatus::Delivered));
        $this->assertTrue(OrderStatus::Shipped->canTransitionTo(OrderStatus::Refunded));
        $this->assertFalse(OrderStatus::Shipped->canTransitionTo(OrderStatus::Processing));
    }

    public function test_cancelled_and_refunded_are_terminal(): void
    {
        $this->assertSame([], OrderStatus::Cancelled->allowedTransitions());
        $this->assertSame([], OrderStatus::Refunded->allowedTransitions());
    }
}
