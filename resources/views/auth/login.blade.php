
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | FurniStay</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263449;
        }

        .login-wrapper {
            min-height: calc(100vh - 76px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 950px;
            min-height: 530px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(20, 34, 56, 0.10);
        }

        .login-image {
            background:
                linear-gradient(rgba(20, 34, 56, 0.78), rgba(20, 34, 56, 0.88)),
                url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1000&q=85');

            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 45px;
        }

        .login-image h1 {
            font-size: 36px;
            line-height: 1.25;
            margin: 0 0 18px;
        }

        .login-image h1 span {
            color: #dfb968;
        }

        .login-image p {
            color: #e1e7ef;
            line-height: 1.8;
            font-size: 15px;
            max-width: 350px;
        }

        .gold-line {
            width: 65px;
            height: 4px;
            background: #c49a52;
            margin: 5px 0 20px;
            border-radius: 5px;
        }

        .login-form-section {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-small {
            color: #c49a52;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-form-section h2 {
            color: #142238;
            font-size: 27px;
            margin: 0 0 10px;
        }

        .subtitle {
            color: #8793a3;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 25px;
        }

        .success-message {
            background: #e9f7ef;
            color: #247447;
            border: 1px solid #b9e4ca;
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .error-box {
            background: #fdecec;
            color: #b52d36;
            border: 1px solid #f4caca;
            padding: 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .error-box p {
            margin: 5px 0;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            color: #34445a;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.12);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: #142238;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #243a58;
        }

        .register-link {
            text-align: center;
            color: #8793a3;
            font-size: 13px;
            margin-top: 23px;
        }

        .register-link a {
            color: #b48b43;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            color: #a0a9b5;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 750px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .login-image {
                min-height: 220px;
                padding: 30px;
            }

            .login-image h1 {
                font-size: 28px;
            }

            .login-form-section {
                padding: 35px 28px;
            }
        }

        @media (max-width: 400px) {
            .login-wrapper {
                padding: 25px 12px;
            }

            .login-form-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="login-wrapper">

        <div class="login-card">

            <section class="login-image">

                <h1>
                    Welcome to
                    <span>FurniStay.</span>
                </h1>

                <div class="gold-line"></div>

                <p>
                    Discover quality furniture and manage your
                    hotel furniture shopping experience with ease.
                    Sign in to continue.
                </p>

            </section>

            <section class="login-form-section">

                <div class="brand-small">FurniStay Account</div>

                <h2>User Login</h2>

                <p class="subtitle">
                    Enter your account details to access your dashboard.
                </p>

                @if (session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-box">

                        <strong>Login failed:</strong>

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>

                    <div class="form-group">

                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <button type="submit" class="login-button">
                        Sign In to Your Account
                    </button>

                </form>

                <div class="register-link">
                    Don't have an account?
                    <a href="{{ route('customers.create') }}">
                        Create an Account
                    </a>
                </div>

                <div class="login-footer">
                    &copy; {{ date('Y') }} FurniStay. All rights reserved.
                </div>

            </section>

        </div>

    </main>

</body>
</html>
