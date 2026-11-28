
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | FurniStay</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #17243b;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
            color: #14233d;
        }

        .subtitle {
            color: #687386;
        }

        .back-button {
            background: #c49a45;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .order-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        .order-number {
            font-weight: bold;
            font-size: 18px;
        }

        .status {
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff2cc;
            color: #8a6500;
        }

        .approved {
            background: #d9ecff;
            color: #155a91;
        }

        .rejected {
            background: #ffe0e0;
            color: #a12626;
        }

        .completed {
            background: #d9f5e5;
            color: #187342;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            border-top: 1px solid #eee;
            padding-top: 18px;
        }

        .detail-label {
            display: block;
            color: #7b8492;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            text-align: center;
            border-radius: 10px;
        }

        .empty h2 {
            color: #14233d;
        }

        .empty p {
            color: #687386;
        }

        .pagination {
            margin-top: 25px;
        }

        @media (max-width: 700px) {
            body {
                padding: 18px;
            }

            .order-details {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 400px) {
            .order-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>My Orders</h1>
            <p class="subtitle">
                View your furniture orders and their current status.
            </p>
        </div>

        <a href="{{ route('furniture.index') }}" class="back-button">
            Continue Shopping
        </a>
    </div>

    @if($orders->count() > 0)

        @foreach($orders as $order)

            <div class="order-card">

                <div class="order-top">

                    <div class="order-number">
                        Order #{{ $order->id }}
                    </div>

                    <span class="status {{ strtolower($order->status) }}">
                        {{ $order->status }}
                    </span>

                </div>

                <div class="order-details">

                    <div>
                        <span class="detail-label">Furniture</span>
                        <span class="detail-value">
                            {{ $order->furniture->name ?? 'Unavailable' }}
                        </span>
                    </div>

                    <div>
                        <span class="detail-label">Quantity</span>
                        <span class="detail-value">
                            {{ $order->quantity }}
                        </span>
                    </div>

                    <div>
                        <span class="detail-label">Total Price</span>
                        <span class="detail-value">
                            {{ number_format($order->total_price, 2) }} RWF
                        </span>
                    </div>

                    <div>
                        <span class="detail-label">Order Date</span>
                        <span class="detail-value">
                            {{ $order->created_at->format('d M Y') }}
                        </span>
                    </div>

                </div>

            </div>

        @endforeach

        <div class="pagination">
            {{ $orders->links() }}
        </div>

    @else

        <div class="empty">
            <h2>No Orders Yet</h2>

            <p>
                You have not placed any furniture orders yet.
            </p>

            <a href="{{ route('furniture.index') }}" class="back-button">
                Browse Furniture
            </a>
        </div>

    @endif

</div>

</body>
</html>
