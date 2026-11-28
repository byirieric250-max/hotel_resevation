
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Shopping Cart | FurniStay</title>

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
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 22px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #142238;
            font-size: 28px;
            margin: 0 0 9px;
        }

        .page-header p {
            color: #718096;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }

        .success-message {
            background: #e9f7ef;
            border: 1px solid #b9e4ca;
            color: #247447;
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-box {
            background: #fdecec;
            border: 1px solid #f4caca;
            color: #b52d36;
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-box p {
            margin: 5px 0;
        }

        .cart-card {
            background: white;
            border: 1px solid #e9edf2;
            border-radius: 11px;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.05);
            overflow: hidden;
        }

        .cart-heading {
            padding: 22px 24px;
            border-bottom: 1px solid #edf0f3;
        }

        .cart-heading h2 {
            color: #142238;
            font-size: 18px;
            margin: 0 0 6px;
        }

        .cart-heading p {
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
            min-width: 750px;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fb;
            color: #566579;
            text-align: left;
            padding: 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #e9edf2;
        }

        td {
            padding: 18px 16px;
            border-bottom: 1px solid #edf0f3;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fbfcfe;
        }

        .furniture-name {
            color: #142238;
            font-weight: bold;
        }

        .price {
            color: #566579;
            white-space: nowrap;
        }

        .subtotal {
            color: #142238;
            font-weight: bold;
            white-space: nowrap;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .quantity-form input {
            width: 75px;
            padding: 9px;
            border: 1px solid #dce2e9;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
        }

        .quantity-form input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.12);
        }

        .update-button {
            background: #c49a52;
            color: #142238;
            border: none;
            padding: 9px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .update-button:hover {
            background: #dfb968;
        }

        .remove-button {
            background: #fde8e8;
            color: #a8323b;
            border: none;
            padding: 9px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .remove-button:hover {
            background: #f7d1d1;
        }

        .cart-bottom {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .cart-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .continue-button {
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

        .continue-button:hover {
            background: #243a58;
        }

        .checkout-button {
            background: #c49a52;
            color: #142238;
            padding: 13px 20px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .checkout-button:hover {
            background: #dfb968;
        }

        .total-box {
            background: #f8f5ed;
            border: 1px solid #eadbbd;
            border-radius: 8px;
            padding: 17px 22px;
            min-width: 240px;
        }

        .total-box span {
            display: block;
            color: #566579;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .total-box strong {
            color: #142238;
            font-size: 23px;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: #142238;
            margin: 0 0 10px;
            font-size: 20px;
        }

        .empty-state p {
            color: #8995a5;
            font-size: 14px;
            margin: 0 0 22px;
        }

        @media (max-width: 650px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .cart-bottom {
                align-items: stretch;
                flex-direction: column;
                padding: 18px;
            }

            .cart-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .continue-button,
            .checkout-button {
                width: 100%;
                text-align: center;
            }

            .total-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="page-header">

            <h1>My Shopping Cart</h1>

            <p>
                Review your selected furniture, update quantities
                and check your total before proceeding.
            </p>

        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-box">

                <strong>Please correct the following errors:</strong>

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>
        @endif

        <div class="cart-card">

            <div class="cart-heading">

                <h2>Shopping Cart Items</h2>

                <p>
                    Review the furniture you have added to your cart.
                </p>

            </div>

            @if($cartItems->count() > 0)

                <div class="table-responsive">

                    <table>

                        <thead>
                            <tr>
                                <th>Furniture</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($cartItems as $item)

                                <tr>

                                    <td class="furniture-name">
                                        {{ $item->furniture->name }}
                                    </td>

                                    <td class="price">
                                        {{ number_format($item->furniture->price, 2) }} RWF
                                    </td>

                                    <td>

                                        <form
                                            action="{{ route('cart.update', $item->id) }}"
                                            method="POST"
                                            class="quantity-form"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                value="{{ $item->quantity }}"
                                                required
                                                aria-label="Furniture quantity"
                                            >

                                            <button type="submit" class="update-button">
                                                Update
                                            </button>

                                        </form>

                                    </td>

                                    <td class="subtotal">
                                        {{ number_format($item->furniture->price * $item->quantity, 2) }}
                                        RWF
                                    </td>

                                    <td>

                                        <form
                                            action="{{ route('cart.destroy', $item->id) }}"
                                            method="POST"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="remove-button"
                                                onclick="return confirm('Remove this furniture from your cart?')"
                                            >
                                                Remove
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="cart-bottom">

                    <div class="cart-actions">

                        <a href="{{ route('furniture.index') }}" class="continue-button">
                            Continue Shopping
                        </a>

                        <form
                            action="{{ route('cart.checkout') }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to place this order?');"
                        >

                            @csrf

                            <button type="submit" class="checkout-button">
                                Proceed to Checkout
                            </button>

                        </form>

                    </div>

                    <div class="total-box">

                        <span>Cart Total</span>

                        <strong>
                            {{ number_format($total, 2) }} RWF
                        </strong>

                    </div>

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">🛒</div>

                    <h3>Your shopping cart is empty</h3>

                    <p>
                        You have not added any furniture to your cart yet.
                        Explore our furniture collection to get started.
                    </p>

                    <a href="{{ route('furniture.index') }}" class="continue-button">
                        Explore Furniture
                    </a>

                </div>

            @endif

        </div>

    </main>

</body>
</html>
