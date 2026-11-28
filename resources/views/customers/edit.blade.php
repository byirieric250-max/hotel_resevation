
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Customer | FurniStay</title>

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
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.08);
            border: 1px solid #e9edf2;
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

        .customer-summary {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f8f5ed;
            border-left: 4px solid #c49a52;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 27px;
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #142238;
            color: #e2b96e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .customer-summary strong {
            color: #142238;
            display: block;
            margin-bottom: 5px;
        }

        .customer-summary span {
            color: #718096;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 22px;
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

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            color: #263449;
            background: white;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.13);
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

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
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
            transition: 0.2s;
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
                align-items: stretch;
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
                <h1>Edit Customer Information</h1>

                <p>
                    Update the customer's personal and contact information
                    in the FurniStay management system.
                </p>
            </div>

            <div class="customer-summary">

                <div class="avatar">
                    {{ strtoupper(substr($customer->user->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ $customer->user->name }}</strong>
                    <span>Customer ID: #{{ $customer->id }}</span>
                </div>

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

            <form action="{{ route('customers.update', $customer->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">
                        Customer Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $customer->user->name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">
                        Email Address <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $customer->user->email) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">
                        Phone Number <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $customer->phone) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="address">
                        Address <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $customer->address) }}"
                        required
                    >
                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-button">
                        Update Customer
                    </button>

                    <a href="{{ route('customers.index') }}"
                       class="back-button">
                        Back to Customers
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
