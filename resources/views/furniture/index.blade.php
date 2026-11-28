
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Furniture Collection | FurniStay</title>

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
            margin: 0 auto;
            padding: 45px 25px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .heading-text h1 {
            margin: 0 0 10px;
            font-size: 30px;
            color: #142238;
        }

        .heading-text p {
            margin: 0;
            color: #718096;
            font-size: 15px;
        }

        .add-button {
            display: inline-block;
            background: #c49a52;
            color: #142238;
            padding: 13px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .add-button:hover {
            background: #dfb968;
            transform: translateY(-2px);
        }

        .success-message {
            background: #e5f7ec;
            color: #237443;
            border: 1px solid #b8e5c7;
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 25px;
        }

        .search-container {
            background: white;
            padding: 20px;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.04);
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            min-width: 0;
            padding: 13px 15px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .search-input:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.12);
        }

        .search-button {
            background: #142238;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .search-button:hover {
            background: #263d5c;
        }

        .clear-button {
            display: inline-block;
            background: #f1f3f6;
            color: #566579;
            padding: 13px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .clear-button:hover {
            background: #e4e8ed;
        }

        .search-results {
            color: #718096;
            font-size: 13px;
            margin-top: 12px;
        }

        .furniture-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .furniture-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.07);
            border: 1px solid #e9edf2;
            transition: 0.3s;
        }

        .furniture-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(20, 34, 56, 0.12);
        }

        .card-top {
            height: 12px;
            background: #c49a52;
        }

        .card-content {
            padding: 23px;
        }

        .furniture-id {
            color: #a0a9b5;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .furniture-name {
            color: #142238;
            font-size: 21px;
            margin: 12px 0;
        }

        .description {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
            min-height: 48px;
            overflow-wrap: anywhere;
        }

        .furniture-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 22px 0;
            padding: 15px 0;
            border-top: 1px solid #edf0f3;
            border-bottom: 1px solid #edf0f3;
        }

        .price {
            color: #b1873e;
            font-size: 19px;
            font-weight: bold;
        }

        .quantity {
            background: #edf3f8;
            color: #43566d;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .action-button {
            display: inline-block;
            border: none;
            padding: 10px 13px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .view-button {
            background: #142238;
            color: white;
        }

        .view-button:hover {
            background: #263d5c;
        }

        .edit-button {
            background: #fff2d9;
            color: #93651c;
        }

        .edit-button:hover {
            background: #f5dfb4;
        }

        .delete-button {
            background: #fde8e8;
            color: #b52d36;
        }

        .delete-button:hover {
            background: #f8d1d1;
        }

        .cart-button {
            background: #c49a52;
            color: #142238;
        }

        .cart-button:hover {
            background: #dfb968;
        }

        .delete-form,
        .cart-form {
            margin: 0;
        }

        .empty-message {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: #718096;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.05);
            grid-column: 1 / -1;
        }

        .pagination-container {
            margin-top: 35px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 950px) {
            .furniture-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .page-container {
                padding: 30px 15px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .heading-text h1 {
                font-size: 25px;
            }

            .search-form {
                flex-direction: column;
            }

            .search-button,
            .clear-button {
                text-align: center;
                width: 100%;
            }

            .furniture-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .action-button {
                text-align: center;
                width: 100%;
            }

            .delete-form,
            .cart-form {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="page-heading">

            <div class="heading-text">
                <h1>Furniture Collection</h1>
                <p>Explore and manage the furniture available in your hotel.</p>
            </div>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('furniture.create') }}" class="add-button">
                    + Register New Furniture
                </a>
            @endif

        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- Furniture search form -->
        <div class="search-container">

            <form action="{{ route('furniture.index') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="search"
                    name="search"
                    class="search-input"
                    placeholder="Search furniture by name or description..."
                    value="{{ $search ?? request('search') }}"
                >

                <button type="submit" class="search-button">
                    Search
                </button>

                @if(request('search'))
                    <a href="{{ route('furniture.index') }}" class="clear-button">
                        Clear
                    </a>
                @endif

            </form>

            @if(request('search'))
                <div class="search-results">
                    Search results for:
                    <strong>{{ request('search') }}</strong>
                    — {{ $furniture->total() }} item(s) found.
                </div>
            @endif

        </div>

        <div class="furniture-grid">

            @forelse($furniture as $item)

                <div class="furniture-card">

                    <div class="card-top"></div>

                    <div class="card-content">

                        <span class="furniture-id">
                            FURNITURE #{{ $item->id }}
                        </span>

                        <h2 class="furniture-name">
                            {{ $item->name }}
                        </h2>

                        <p class="description">
                            {{ $item->description }}
                        </p>

                        <div class="furniture-details">

                            <span class="price">
                                {{ number_format($item->price, 2) }} RWF
                            </span>

                            <span class="quantity">
                                Stock: {{ $item->quantity }}
                            </span>

                        </div>

                        <div class="actions">

                            <a href="{{ route('furniture.show', $item->id) }}"
                               class="action-button view-button">
                                View Details
                            </a>

                            @if(Auth::user()->role === 'admin')

                                <a href="{{ route('furniture.edit', $item->id) }}"
                                   class="action-button edit-button">
                                    Edit
                                </a>

                                <form action="{{ route('furniture.destroy', $item->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Are you sure you want to delete this furniture?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-button delete-button">
                                        Delete
                                    </button>

                                </form>

                            @elseif(Auth::user()->role === 'customer')

                                @if($item->quantity > 0)

                                    <form action="{{ route('cart.store') }}"
                                          method="POST"
                                          class="cart-form">

                                        @csrf

                                        <input type="hidden"
                                               name="furniture_id"
                                               value="{{ $item->id }}">

                                        <input type="hidden"
                                               name="quantity"
                                               value="1">

                                        <button type="submit"
                                                class="action-button cart-button">
                                            Add to Cart
                                        </button>

                                    </form>

                                @else

                                    <span class="quantity">
                                        Out of Stock
                                    </span>

                                @endif

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="empty-message">

                    <h2>
                        @if(request('search'))
                            No Matching Furniture Found
                        @else
                            No Furniture Available
                        @endif
                    </h2>

                    <p>
                        @if(request('search'))
                            Try another furniture name or description.
                        @else
                            There are currently no furniture records in the system.
                        @endif
                    </p>

                </div>

            @endforelse

        </div>

        <div class="pagination-container">
            {{ $furniture->links() }}
        </div>

    </main>

</body>
</html>
