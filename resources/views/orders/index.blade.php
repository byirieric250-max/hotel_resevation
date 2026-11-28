
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Management | FurniStay</title>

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
            max-width: 1450px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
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

        .add-button {
            display: inline-block;
            background: #c49a52;
            color: #142238;
            padding: 13px 19px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .add-button:hover {
            background: #dfb968;
            transform: translateY(-2px);
        }

        .summary-card {
            background: #142238;
            color: white;
            padding: 22px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .summary-card span {
            color: #dce4ee;
            font-size: 14px;
        }

        .summary-card strong {
            color: #e2b96e;
            font-size: 27px;
        }

        .success-message {
            background: #e9f7ef;
            border: 1px solid #b9e4ca;
            color: #247447;
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .table-card {
            background: white;
            border-radius: 11px;
            border: 1px solid #e9edf2;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.05);
            overflow: hidden;
        }

        .table-heading {
            padding: 22px 24px;
            border-bottom: 1px solid #edf0f3;
        }

        .table-heading h2 {
            color: #142238;
            font-size: 18px;
            margin: 0 0 6px;
        }

        .table-heading p {
            color: #8995a5;
            font-size: 13px;
            margin: 0;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fb;
            color: #566579;
            text-align: left;
            padding: 15px 13px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e9edf2;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fbfcfe;
        }

        .order-id {
            color: #a47b35;
            font-weight: bold;
        }

        .customer-name {
            color: #142238;
            font-weight: bold;
        }

        .furniture-name {
            color: #566579;
        }

        .price {
            color: #142238;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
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

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
        }

        .view-button {
            background: #e7eef8;
            color: #285a9c;
            padding: 8px 11px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .view-button:hover {
            background: #d6e3f4;
        }

        .status-form {
            display: flex;
            gap: 5px;
        }

        .status-form select {
            max-width: 105px;
            padding: 7px;
            border: 1px solid #dce2e9;
            border-radius: 5px;
            background: white;
            color: #263449;
            font-size: 12px;
        }

        .update-button {
            background: #c49a52;
            color: #142238;
            padding: 8px 10px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .update-button:hover {
            background: #dfb968;
        }

        .delete-button {
            background: #fde8e8;
            color: #a8323b;
            padding: 8px 10px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .delete-button:hover {
            background: #f7d1d1;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #8995a5;
        }

        .empty-state strong {
            display: block;
            color: #263449;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .pagination {
            padding: 20px 24px;
        }

        @media (max-width: 650px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .add-button {
                width: 100%;
                text-align: center;
            }

            .summary-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="page-header">

            <div>
                <h1>Customer Orders</h1>

                <p>
                    Manage customer purchases, review order details
                    and update order statuses.
                </p>
            </div>

            <a href="{{ route('orders.create') }}" class="add-button">
                + Register New Order
            </a>

        </div>

        <div class="summary-card">

            <span>Orders displayed on this page</span>

            <strong>{{ $orders->count() }}</strong>

        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-card">

            <div class="table-heading">
                <h2>Order Records</h2>

                <p>
                    Review and manage the orders registered in FurniStay.
                </p>
            </div>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Furniture</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td class="order-id">
                                    #{{ $order->id }}
                                </td>

                                <td class="customer-name">
                                    {{ $order->customer->user->name }}
                                </td>

                                <td class="furniture-name">
                                    {{ $order->furniture->name }}
                                </td>

                                <td>
                                    {{ $order->quantity }}
                                </td>

                                <td class="price">
                                    {{ number_format($order->total_price, 2) }} RWF
                                </td>

                                <td>
                                    <span class="status status-{{ strtolower($order->status) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('orders.show', $order->id) }}"
                                            class="view-button"
                                        >
                                            View
                                        </a>

                                        <form
                                            action="{{ route('orders.update', $order->id) }}"
                                            method="POST"
                                            class="status-form"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <select name="status" aria-label="Order status">

                                                <option value="pending"
                                                    {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="approved"
                                                    {{ $order->status == 'approved' ? 'selected' : '' }}>
                                                    Approved
                                                </option>

                                                <option value="rejected"
                                                    {{ $order->status == 'rejected' ? 'selected' : '' }}>
                                                    Rejected
                                                </option>

                                                <option value="completed"
                                                    {{ $order->status == 'completed' ? 'selected' : '' }}>
                                                    Completed
                                                </option>

                                            </select>

                                            <button type="submit" class="update-button">
                                                Update
                                            </button>

                                        </form>

                                        <form
                                            action="{{ route('orders.destroy', $order->id) }}"
                                            method="POST"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                                onclick="return confirm('Are you sure you want to delete this order?')"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">

                                    <div class="empty-state">
                                        <strong>No orders found</strong>

                                        There are currently no customer orders to display.
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $orders->links() }}
            </div>

        </div>

    </main>

</body>
</html>
