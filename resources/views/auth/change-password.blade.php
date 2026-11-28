
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password | FurniStay</title>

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

        .page-container {
            min-height: calc(100vh - 76px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .password-card {
            width: 100%;
            max-width: 550px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(20, 34, 56, 0.08);
        }

        .brand-label {
            color: #b48b43;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        h1 {
            color: #142238;
            font-size: 27px;
            margin: 0 0 12px;
        }

        .description {
            color: #7d8999;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 20px;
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
            padding: 13px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.12);
        }

        .success-message {
            background: #e9f7ef;
            color: #247447;
            border: 1px solid #b9e4ca;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box {
            background: #fdecec;
            color: #b52d36;
            border: 1px solid #f4caca;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box p {
            margin: 5px 0;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .save-button {
            flex: 1;
            background: #142238;
            color: white;
            border: none;
            padding: 13px 18px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .save-button:hover {
            background: #243a58;
        }

        .back-button {
            display: inline-block;
            padding: 13px 18px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            text-decoration: none;
            color: #566579;
            font-size: 13px;
            font-weight: bold;
            text-align: center;
        }

        .back-button:hover {
            background: #f5f6f8;
        }

        .security-note {
            margin-top: 25px;
            padding: 14px;
            background: #f8f5ed;
            border-left: 4px solid #c49a52;
            border-radius: 5px;
            color: #6c6049;
            font-size: 12px;
            line-height: 1.7;
        }

        @media (max-width: 500px) {
            .password-card {
                padding: 27px 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .save-button,
            .back-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="password-card">

            <div class="brand-label">FurniStay Security</div>

            <h1>Change Your Password</h1>

            <p class="description">
                Update your account password regularly to help
                keep your FurniStay account secure.
            </p>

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

            <form action="{{ route('password.update') }}" method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="current_password">
                        Current Password
                    </label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Enter your current password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="new_password">
                        New Password
                    </label>

                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        placeholder="Enter your new password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="new_password_confirmation">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        id="new_password_confirmation"
                        name="new_password_confirmation"
                        placeholder="Confirm your new password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <div class="form-actions">

                    <button type="submit" class="save-button">
                        Update Password
                    </button>

                    <a href="{{ route('furniture.index') }}" class="back-button">
                        Back to Furniture
                    </a>

                </div>

            </form>

            <div class="security-note">
                <strong>Security reminder:</strong>
                Your new password must contain at least 8 characters.
                Never share your password with anyone.
            </div>

        </div>

    </main>

</body>
</html>
