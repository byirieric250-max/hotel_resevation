
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register New Order | FurniStay</title>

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
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #e9edf2;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.07);
        }

        .form-heading {
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f3;
        }

        .form-heading h1 {
            color: #142238;
            font-size: 27px;
            margin: 0 0 10px;
        }

        .form-heading p {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            color: #263449;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .required {
            color: #bd4149;
        }

        select,
        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            background: white;
            color: #263449;
            font-size: 14px;
            font-family: Arial, sans-serif;
            outline: none;
            transition: 0.2s;
        }

        select:focus,
        input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.13);
        }

        .field-help {
            display: block;
            color: #8995a5;
            font-size: 12px;
            margin-top: 7px;
        }

        .error-box {
            background: #fdecec;
            border: 1px solid #f4caca;
            color: #b52d36;
            padding: 15px 18px;
            border-radius: 7px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .error-box ul {
            margin: 8px 0 0;
            padding-left: 20px;
            line-height: 1.7;
        }

        .information-card {
            background: #f8f5ed;
            border: 1px solid #eadbbd;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 25px;
            color: #566579;
            font-size: 13px;
            line-height: 1.6;
        }

        .information-card strong {
            display: block;
            color: #142238;
            margin-bottom: 5px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .submit-button {
            background: #c49a52;
            color: #142238;
            border: none;
            padding: 14px 24px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-button:hover {
            background: #dfb968;
            transform: translateY(-2px);
        }

        .back-button {
            display: inline-block;
            background: #edf1f5;
            color: #43566d;
            padding: 14px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-button:hover {
            background: #dfe6ed;
        }

        @media (max-width: 600px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .form-card {
                padding: 23px 18px;
            }

            .form-heading h1 {
                font-size: 23px;
            }

            .form-actions {
                flex-direction: column;
            }

            .submit-button,
            .back-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="form-card">

            <div class="form-heading">

                <h1>Register New Order</h1>

                <p>
                    Select a customer, choose furniture and enter the
                    required quantity to register a new order.
                </p>

            </div>

            @if($errors->any())
                <div class="error-box">

                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <div class="information-card">
                <strong>Order Registration</strong>

                Make sure you select the correct customer and furniture.
                Check the available stock before submitting the order.
            </div>

            <form action="{{ route('orders.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="customer_id">
                        Select Customer <span class="required">*</span>
                    </label>

                    <select name="customer_id" id="customer_id" required>

                        <option value="">-- Select Customer --</option>

                        @foreach($customers as $customer)

                            <option
                                value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                            >
                                {{ $customer->user->name }}
                            </option>

                        @endforeach

                    </select>

                    <span class="field-help">
                        Choose the customer placing this order.
                    </span>

                </div>

                <div class="form-group">

                    <label for="furniture_id">
                        Select Furniture <span class="required">*</span>
                    </label>

                    <select name="furniture_id" id="furniture_id" required>

                        <option value="">-- Select Furniture --</option>

                        @foreach($furniture as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ old('furniture_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->name }} -
                                {{ number_format($item->price, 2) }} RWF
                                (Available: {{ $item->quantity }})
                            </option>

                        @endforeach

                    </select>

                    <span class="field-help">
                        Furniture prices and available quantities are displayed
                        in the selection list.
                    </span>

                </div>

                <div class="form-group">

                    <label for="quantity">
                        Order Quantity <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="1"
                        value="{{ old('quantity', 1) }}"
                        required
                    >

                    <span class="field-help">
                        Enter the number of furniture items requested.
                    </span>

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-button">
                        Place Order
                    </button>

                    <a href="{{ route('orders.index') }}" class="back-button">
                        Back to Orders
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
