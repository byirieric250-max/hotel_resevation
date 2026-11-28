
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Registration | FurniStay</title>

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
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #e9edf2;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.08);
        }

        .form-heading {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f3;
        }

        .brand-mark {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #142238;
            color: #e2b96e;
            border-radius: 12px;
            font-size: 25px;
            font-weight: bold;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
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
            color: #263449;
            font-family: Arial, sans-serif;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.13);
        }

        .input-help {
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

        .form-actions {
            margin-top: 28px;
        }

        .submit-button {
            width: 100%;
            background: #c49a52;
            color: #142238;
            border: none;
            padding: 15px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-button:hover {
            background: #dfb968;
            transform: translateY(-2px);
        }

        .form-footer {
            text-align: center;
            margin-top: 22px;
            color: #718096;
            font-size: 14px;
        }

        .form-footer a {
            color: #a47b35;
            font-weight: bold;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .form-card {
                padding: 23px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .form-heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="form-card">

            <div class="form-heading">

                <div class="brand-mark">F</div>

                <h1>Create Your FurniStay Account</h1>

                <p>
                    Register as a customer to explore furniture,
                    manage your shopping cart and place orders.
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

            <form action="{{ route('customers.store') }}" method="POST">

                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">
                            Customer Name <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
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
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group full-width">
                        <label for="password">
                            Password <span class="required">*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a secure password"
                            autocomplete="new-password"
                            required
                        >

                        <span class="input-help">
                            Choose a strong password that you do not use elsewhere.
                        </span>
                    </div>

                    <div class="form-group">
                        <label for="phone">
                            Phone Number <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Enter phone number"
                            autocomplete="tel"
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
                            value="{{ old('address') }}"
                            placeholder="Enter your address"
                            autocomplete="street-address"
                            required
                        >
                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-button">
                        Create Customer Account
                    </button>

                </div>

            </form>

            <div class="form-footer">
                Already have an account?
                <a href="{{ route('login') }}">Login here</a>
            </div>

        </div>

    </main>

</body>
</html>
