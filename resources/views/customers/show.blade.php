
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Profile | FurniStay</title>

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
            max-width: 900px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.08);
            border: 1px solid #e9edf2;
        }

        .profile-banner {
            background: #142238;
            padding: 35px;
            color: white;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .profile-avatar {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #c49a52;
            color: #142238;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            font-weight: bold;
            border: 4px solid rgba(255,255,255,0.3);
        }

        .profile-title h1 {
            margin: 0 0 9px;
            font-size: 27px;
        }

        .profile-title p {
            color: #d5dce5;
            margin: 0;
            font-size: 14px;
        }

        .profile-content {
            padding: 35px;
        }

        .section-heading {
            color: #142238;
            font-size: 18px;
            margin: 0 0 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f3;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail-item {
            background: #f8f9fb;
            padding: 17px;
            border-radius: 8px;
            border: 1px solid #edf0f3;
            min-width: 0;
        }

        .detail-label {
            display: block;
            color: #8994a3;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 9px;
        }

        .detail-value {
            display: block;
            color: #263449;
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .profile-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #edf0f3;
        }

        .action-button {
            display: inline-block;
            padding: 13px 19px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-button {
            background: #edf1f5;
            color: #43566d;
        }

        .back-button:hover {
            background: #dfe6ed;
        }

        .edit-button {
            background: #c49a52;
            color: #142238;
        }

        .edit-button:hover {
            background: #dfb968;
        }

        @media (max-width: 600px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .profile-banner {
                padding: 25px 20px;
            }

            .profile-content {
                padding: 23px 18px;
            }

            .profile-title h1 {
                font-size: 22px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .profile-actions {
                flex-direction: column;
            }

            .action-button {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="profile-card">

            <div class="profile-banner">

                <div class="profile-header">

                    <div class="profile-avatar">
                        {{ strtoupper(substr($customer->user->name, 0, 1)) }}
                    </div>

                    <div class="profile-title">
                        <h1>{{ $customer->user->name }}</h1>
                        <p>FurniStay Registered Customer</p>
                    </div>

                </div>

            </div>

            <div class="profile-content">

                <h2 class="section-heading">
                    Customer Information
                </h2>

                <div class="details-grid">

                    <div class="detail-item">
                        <span class="detail-label">Customer ID</span>
                        <span class="detail-value">
                            #{{ $customer->id }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Full Name</span>
                        <span class="detail-value">
                            {{ $customer->user->name }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Email Address</span>
                        <span class="detail-value">
                            {{ $customer->user->email }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Phone Number</span>
                        <span class="detail-value">
                            {{ $customer->phone }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Address</span>
                        <span class="detail-value">
                            {{ $customer->address }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Registration Date</span>
                        <span class="detail-value">
                            {{ $customer->created_at->format('d M Y') }}
                        </span>
                    </div>

                </div>

                <div class="profile-actions">

                    <a href="{{ route('customers.index') }}"
                       class="action-button back-button">
                        Back to Customers
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('customers.edit', $customer->id) }}"
                           class="action-button edit-button">
                            Edit Customer
                        </a>
                    @endif

                </div>

            </div>

        </div>

    </main>

</body>
</html>
