<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .receipt { max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px; }
        .receipt-header { text-align: center; margin-bottom: 20px; }
        .receipt-table { width: 100%; border-collapse: collapse; }
        .receipt-table th, .receipt-table td { border: 1px solid #ddd; padding: 8px; }
        .receipt-table th { background-color: #f8f9fa; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h2>POS Receipt</h2>
            <p>Order ID: {{ $order->order_id }}</p>
            <p>Date: {{ $order->order_date->format('d/m/Y H:i') }}</p>
        </div>
        <h4>Customer: {{ $order->customer ? $order->customer->name : 'Guest' }}</h4>
        @if ($order->customer)
            <p>Points Balance: {{ $order->customer->point }}</p>
            <p>Points Earned: {{ floor($order->total_amount / 500) }}</p>
        @endif
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Discount (%)</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->item->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ $item->discount }}</td>
                        <td>{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-right">Grand Total:</th>
                    <th>{{ number_format($order->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
        <h5 class="mt-3">Payment Details:</h5>
        @foreach ($order->payments as $payment)
            <p>Payment Method 1: {{ ucfirst($payment->payment_method_1) }} - {{ number_format($payment->amount_paid, 2) }}</p>
            @if ($payment->payment_method_2 && $payment->amount_paid_2 > 0)
                <p>Payment Method 2: {{ ucfirst($payment->payment_method_2) }} - {{ number_format($payment->amount_paid_2, 2) }}</p>
            @endif
            <p>Change Due: {{ number_format($payment->remaining_amount, 2) }}</p>
        @endforeach
        <div class="text-center mt-4">
            <button class="btn btn-primary" onclick="window.print()">Print</button>
        </div>
    </div>
</body>
</html>
