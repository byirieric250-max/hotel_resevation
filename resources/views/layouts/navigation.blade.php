
<style>
    .main-navigation {
        background: #142238;
        color: #ffffff;
        padding: 0 5%;
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        font-family: Arial, sans-serif;
    }

    .brand-name {
        color: #d6ad60;
        font-size: 25px;
        font-weight: 800;
        text-decoration: none;
        letter-spacing: 1px;
    }

    .brand-name span {
        color: white;
    }

    .navigation-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .navigation-links a {
        color: #e5eaf1;
        text-decoration: none;
        padding: 11px 14px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 6px;
        transition: 0.3s ease;
    }

    .navigation-links a:hover {
        background: #243a58;
        color: #e6bc70;
    }

    .navigation-links .add-furniture {
        background: #c49a52;
        color: #142238;
    }

    .navigation-links .add-furniture:hover {
        background: #e0b968;
        color: #142238;
    }

    .navigation-links form {
        margin: 0;
    }

    .navigation-links button {
        background: #a83e43;
        color: white;
        border: none;
        padding: 11px 17px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .navigation-links button:hover {
        background: #c44d53;
    }

    @media (max-width: 768px) {
        .main-navigation {
            padding: 18px 5%;
            flex-direction: column;
            align-items: flex-start;
        }

        .navigation-links {
            width: 100%;
            gap: 5px;
        }

        .navigation-links a {
            padding: 9px 10px;
        }
    }
</style>

<nav class="main-navigation">

    <a href="{{ route('furniture.index') }}" class="brand-name">
        Furni<span>Stay.</span>
    </a>

    <div class="navigation-links">

        @auth

            <a href="{{ route('furniture.index') }}">
                Furniture
            </a>

            @if (Auth::user()->role === 'admin')

                <a href="{{ route('furniture.create') }}" class="add-furniture">
                    + Add Furniture
                </a>

                <a href="{{ route('customers.index') }}">
                    Customers
                </a>

                <a href="{{ route('orders.index') }}">
                    Orders
                </a>

            @elseif (Auth::user()->role === 'customer')

                <a href="{{ route('cart.index') }}">
                    Shopping Cart
                </a>

                <a href="{{ route('customer.orders') }}">
                    My Orders
                </a>

            @endif

            <a href="{{ route('password.edit') }}">
                Change Password
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    Logout
                </button>
            </form>

        @else

            <a href="{{ route('login') }}">
                Login
            </a>

            <a href="{{ route('customers.create') }}" class="add-furniture">
                Create Account
            </a>

        @endauth

    </div>

</nav>
