<?php

namespace App\Services;

use App\Models\Order;
use RuntimeException;

class PaymentService
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function getEnabledMethods(): array
    {
        return array_filter(
            config('payment.methods', []),
            fn (array $method) => (bool) ($method['enabled'] ?? false)
        );
    }

    public function isMethodEnabled(string $method): bool
    {
        return (bool) config("payment.methods.{$method}.enabled", false);
    }

    public function getDefaultMethod(): string
    {
        $default = config('payment.default_method', 'cod');

        if ($this->isMethodEnabled($default)) {
            return $default;
        }

        $enabled = array_keys($this->getEnabledMethods());

        return $enabled[0] ?? 'cod';
    }

    /**
     * Prepare initial payment state and optional redirect URL for an order.
     *
     * @return array{payment_status: string, payment_reference: ?string, redirect_url: ?string, payload: array<string, mixed>}
     */
    public function initiatePayment(Order $order, string $method): array
    {
        if (! $this->isMethodEnabled($method)) {
            throw new RuntimeException("Payment method '{$method}' is not currently enabled.");
        }

        return match ($method) {
            'cod' => [
                'payment_status' => 'pending',
                'payment_reference' => 'COD-'.$order->id.'-'.strtoupper(substr(md5((string) microtime(true)), 0, 6)),
                'redirect_url' => null,
                'payload' => ['gateway' => 'cod', 'currency' => $order->currency],
            ],
            'stripe' => $this->initiateConfiguredGateway($order, 'stripe'),
            'paymob' => $this->initiateConfiguredGateway($order, 'paymob'),
            'fawry' => $this->initiateConfiguredGateway($order, 'fawry'),
            default => throw new RuntimeException("Unsupported payment method '{$method}'."),
        };
    }

    /**
     * Placeholder hook for external online gateways when credentials are configured.
     *
     * @return array{payment_status: string, payment_reference: ?string, redirect_url: ?string, payload: array<string, mixed>}
     */
    protected function initiateConfiguredGateway(Order $order, string $gateway): array
    {
        return [
            'payment_status' => 'pending',
            'payment_reference' => strtoupper($gateway).'-'.$order->id,
            'redirect_url' => null,
            'payload' => [
                'gateway' => $gateway,
                'currency' => $order->currency,
                'configured' => true,
            ],
        ];
    }
}
