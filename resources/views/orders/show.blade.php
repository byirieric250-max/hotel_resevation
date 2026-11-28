
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details | FurniStay</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #263449;
        }

        .page-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #142238;
            font-size: 28px;
            margin: 0 0 8px;
        }

        .page-header p {
            color: #718096;
            font-size: 14px;
            margin: 0;
        }

        .order-card {
            background: white;
            border: 1px solid #e9edf2;
            border-radius: 12px;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.06);
            overflow: hidden;
        }

        .order-banner {
            background: #142238;
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .order-banner h2 {
            color: #e2b96e;
            font-size: 21px;
            margin: 0 0 7px;
        }

        .order-banner p {
            color: #dce4ee;
            font-size: 13px;
            margin: 0;
        }

        .status {
            display: inline-block;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff4d8;
            color: #916515;
        }

        .status-approved {
            background: #e5efff;
            color: #285a9c;
        }

        .status-rejected {
            background: #fde8e8;
            color: #a8323b;
        }

        .status-completed {
            background: #e5f5eb;
            color: #247447;
        }

        .order-content {
            padding: 30px;
        }

        .section-title {
            color: #142238;
            font-size: 17px;
            margin: 0 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f3;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .detail-item {
            background: #f8f9fb;
            padding: 17px;
            border-radius: 8px;
            border: 1px solid #edf0f3;
        }

        .detail-item span {
            display: block;
            color: #8995a5;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .detail-item strong {
            display: block;
            color: #263449;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .total-section {
            background: #f8f5ed;
            border: 1px solid #eadbbd;
            border-radius: 9px;
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .total-section span {
            color: #566579;
            font-size: 14px;
            font-weight: bold;
        }

        .total-section strong {
            color: #142238;
            font-size: 24px;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf0f3;
        }

        .back-button {
            display: inline-block;
            background: #142238;
            color: white;
            padding: 13px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-button:hover {
            background: #243a58;
        }

        .reference {
            color: #8995a5;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .order-banner,
            .order-content {
                padding: 22px 18px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .total-section strong {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="page-header">

            <h1>Order Details</h1>

            <p>
                Review the customer information and purchase details
                for this order.
            </p>

        </div>

        <div class="order-card">

            <div class="order-banner">

                <div>
                    <h2>FurniStay Order #{{ $order->id }}</h2>

                    <p>
                        Registered on
                        {{ $order->created_at->format('d M Y') }}
                    </p>
                </div>

                <span class="status status-{{ strtolower($order->status) }}">
                    {{ ucfirst($order->status) }}
                </span>

            </div>

            <div class="order-content">

                <h3 class="section-title">Customer Information</h3>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Customer Name</span>
                        <strong>{{ $order->customer->user->name }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Email Address</span>
                        <strong>{{ $order->customer->user->email }}</strong>
                    </div>

                </div>

                <h3 class="section-title">Furniture Information</h3>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Furniture Name</span>
                        <strong>{{ $order->furniture->name }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Quantity Ordered</span>
                        <strong>{{ $order->quantity }}</strong>
                    </div>

                </div>

                <div class="total-section">

                    <span>Total Order Price</span>

                    <strong>
                        {{ number_format($order->total_price, 2) }} RWF
                    </strong>

                </div>

                <div class="order-footer">

                    <a href="{{ route('orders.index') }}" class="back-button">
                        Back to Orders List
                    </a>

                    <span class="reference">
                        Order Reference: #{{ $order->id }}
                    </span>

                </div>

            </div>

        </div>

    </main>

</body>
</html>
