
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FurniStay | Hotel Furniture Management</title>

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

        .hero {
            min-height: 570px;
            background:
                linear-gradient(
                    90deg,
                    rgba(20, 34, 56, 0.94),
                    rgba(20, 34, 56, 0.72),
                    rgba(20, 34, 56, 0.25)
                ),
                url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1800&q=90');

            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 70px 8%;
        }

        .hero-content {
            max-width: 650px;
            color: white;
        }

        .hero-label {
            display: inline-block;
            color: #e2bd78;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.2;
            margin: 0 0 20px;
            font-weight: 800;
        }

        .hero h1 span {
            color: #dfb968;
        }

        .hero p {
            color: #e3e8ef;
            font-size: 17px;
            line-height: 1.8;
            max-width: 570px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-button {
            display: inline-block;
            padding: 14px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .primary-button {
            background: #c49a52;
            color: #142238;
        }

        .primary-button:hover {
            background: #e0b968;
            transform: translateY(-2px);
        }

        .secondary-button {
            border: 1px solid #ffffff;
            color: white;
            background: transparent;
        }

        .secondary-button:hover {
            background: white;
            color: #142238;
        }

        .features-section {
            max-width: 1200px;
            margin: 75px auto;
            padding: 0 25px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-label {
            color: #b48b43;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            color: #142238;
            font-size: 32px;
            margin: 12px 0;
        }

        .section-heading p {
            color: #7d8999;
            font-size: 15px;
            line-height: 1.7;
            max-width: 600px;
            margin: 0 auto;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature {
            background: white;
            padding: 32px 27px;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(20, 34, 56, 0.04);
            transition: 0.3s;
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(20, 34, 56, 0.09);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #f8f1e4;
            color: #a9813d;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature h3 {
            color: #142238;
            font-size: 19px;
            margin: 0 0 12px;
        }

        .feature p {
            color: #7d8999;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .about-section {
            background: #142238;
            color: white;
            padding: 65px 25px;
            text-align: center;
        }

        .about-section h2 {
            font-size: 29px;
            margin: 0 0 15px;
        }

        .about-section p {
            max-width: 700px;
            margin: 0 auto;
            color: #d4dce6;
            font-size: 15px;
            line-height: 1.8;
        }

        .about-highlight {
            color: #dfb968;
        }

        footer {
            background: #0e1a2a;
            color: #b7c0cc;
            padding: 25px 20px;
            text-align: center;
            font-size: 13px;
        }

        footer strong {
            color: #dfb968;
        }

        @media (max-width: 850px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 42px;
            }
        }

        @media (max-width: 600px) {
            .hero {
                min-height: 500px;
                padding: 55px 25px;
                background-position: center;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero p {
                font-size: 15px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .section-heading h2 {
                font-size: 26px;
            }

            .hero-button {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main>

        <section class="hero">

            <div class="hero-content">

                <span class="hero-label">
                    Welcome to FurniStay
                </span>

                <h1>
                    Quality Furniture for
                    <span>Better Hotel Spaces.</span>
                </h1>

                <p>
                    Discover and manage quality furniture through
                    one convenient platform. Browse furniture,
                    manage your shopping cart and keep track of
                    your orders with ease.
                </p>

                <div class="hero-buttons">

                    @guest

                        <a href="{{ route('login') }}"
                           class="hero-button primary-button">
                            Sign In
                        </a>

                        <a href="{{ route('customers.create') }}"
                           class="hero-button secondary-button">
                            Create Customer Account
                        </a>

                    @else

                        <a href="{{ route('furniture.index') }}"
                           class="hero-button primary-button">
                            Explore Furniture
                        </a>

                    @endguest

                </div>

            </div>

        </section>

        <section class="features-section">

            <div class="section-heading">

                <span class="section-label">
                    What We Offer
                </span>

                <h2>A Better Furniture Management Experience</h2>

                <p>
                    FurniStay brings furniture browsing,
                    customer management and order management
                    together in one organized platform.
                </p>

            </div>

            <div class="features">

                <div class="feature">

                    <div class="feature-icon">🪑</div>

                    <h3>Furniture Catalogue</h3>

                    <p>
                        Explore available furniture, view product
                        information and check prices and stock
                        quantities.
                    </p>

                </div>

                <div class="feature">

                    <div class="feature-icon">🛒</div>

                    <h3>Shopping Cart</h3>

                    <p>
                        Add furniture to your shopping cart,
                        update quantities and review your
                        selected items.
                    </p>

                </div>

                <div class="feature">

                    <div class="feature-icon">📦</div>

                    <h3>Order Management</h3>

                    <p>
                        Organize customer orders and monitor
                        order information through the
                        management system.
                    </p>

                </div>

                <div class="feature">

                    <div class="feature-icon">👥</div>

                    <h3>Customer Management</h3>

                    <p>
                        Maintain customer records and manage
                        customer information through an
                        organized interface.
                    </p>

                </div>

                <div class="feature">

                    <div class="feature-icon">🔐</div>

                    <h3>Secure Accounts</h3>

                    <p>
                        Access the platform through individual
                        accounts with administrator and
                        customer permissions.
                    </p>

                </div>

                <div class="feature">

                    <div class="feature-icon">📋</div>

                    <h3>Easy Administration</h3>

                    <p>
                        Manage furniture records, customers
                        and orders from one convenient
                        administration interface.
                    </p>

                </div>

            </div>

        </section>

        <section class="about-section">

            <h2>
                Welcome to <span class="about-highlight">FurniStay</span>
            </h2>

            <p>
                Our platform is designed to make hotel furniture
                management easier, more organized and more
                convenient for administrators and customers.
                Enjoy a simple and professional furniture
                management experience.
            </p>

        </section>

    </main>

    <footer>

        <p>
            &copy; {{ date('Y') }}
            <strong>FurniStay.</strong>
            All rights reserved.
        </p>

    </footer>

</body>
</html>
