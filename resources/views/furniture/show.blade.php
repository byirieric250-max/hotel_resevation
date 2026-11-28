
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $furniture->name }} | FurniStay</title>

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
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .details-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(20, 34, 56, 0.08);
        }

        .image-section {
            min-height: 430px;
            background: #e9edf2;
        }

        .image-section img {
            width: 100%;
            height: 100%;
            min-height: 430px;
            object-fit: cover;
            display: block;
        }

        .details-section {
            padding: 40px;
        }

        .category-label {
            display: inline-block;
            background: #f8f0df;
            color: #9b7538;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            color: #142238;
            font-size: 30px;
            margin: 20px 0 12px;
        }

        .description {
            color: #718096;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .price-box {
            background: #f8f5ed;
            border-left: 4px solid #c49a52;
            padding: 18px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .price-label {
            display: block;
            color: #718096;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .price {
            color: #a77d35;
            font-size: 25px;
            font-weight: bold;
        }

        .detail-list {
            border-top: 1px solid #edf0f3;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f3;
            font-size: 14px;
        }

        .detail-row span:first-child {
            color: #718096;
        }

        .detail-row strong {
            color: #263449;
            text-align: right;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .action-button {
            display: inline-block;
            padding: 13px 18px;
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

        .role-note {
            margin-top: 25px;
            color: #8994a3;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .page-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .details-card {
                grid-template-columns: 1fr;
            }

            .image-section,
            .image-section img {
                min-height: 260px;
                max-height: 320px;
            }

            .details-section {
                padding: 25px 20px;
            }

            h1 {
                font-size: 25px;
            }

            .actions {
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

        <div class="details-card">

            <div class="image-section">
                <img
                    src="https://do6raq9h04ex.cloudfront.net/sites/2/2024/06/premier-suite-inn-gall-small-3.jpg"
                    alt="Luxury hotel wooden furniture"
                >
            </div>

            <section class="details-section">

                <span class="category-label">
                    FurniStay Furniture
                </span>

                <h1>{{ $furniture->name }}</h1>

                <p class="description">
                    {{ $furniture->description }}
                </p>

                <div class="price-box">
                    <span class="price-label">Furniture Price</span>

                    <span class="price">
                        {{ number_format($furniture->price, 2) }} RWF
                    </span>
                </div>

                <div class="detail-list">

                    <div class="detail-row">
                        <span>Furniture ID</span>
                        <strong>{{ $furniture->id }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Available Quantity</span>
                        <strong>{{ $furniture->quantity }} items</strong>
                    </div>

                    <div class="detail-row">
                        <span>Registration Date</span>
                        <strong>
                            {{ $furniture->created_at->format('d M Y') }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Account Access</span>
                        <strong>
                            {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Customer' }}
                        </strong>
                    </div>

                </div>

                <div class="actions">

                    <a href="{{ route('furniture.index') }}"
                       class="action-button back-button">
                        Back to Furniture
                    </a>

                    @if(Auth::user()->role === 'admin')

                        <a href="{{ route('furniture.edit', $furniture->id) }}"
                           class="action-button edit-button">
                            Edit Furniture
                        </a>

                    @endif

                </div>

                <p class="role-note">
                    FurniStay Furniture Management System
                </p>

            </section>

        </div>

    </main>

</body>
</html>
