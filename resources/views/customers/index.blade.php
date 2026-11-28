
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Management | FurniStay</title>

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
            padding: 40px 25px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            color: #142238;
            font-size: 29px;
            margin: 0 0 10px;
        }

        .page-heading p {
            color: #718096;
            font-size: 14px;
            margin: 0;
        }

        .summary-card {
            background: #142238;
            color: white;
            padding: 23px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .summary-card span {
            color: #d5dce5;
            font-size: 14px;
        }

        .summary-card strong {
            color: #e2b96e;
            font-size: 27px;
        }

        .table-card {
            background: white;
            border-radius: 11px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(20, 34, 56, 0.06);
            border: 1px solid #e9edf2;
        }

        .table-heading {
            color: #142238;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #142238;
            color: white;
            text-align: left;
            padding: 15px 13px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
            color: #536174;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .customer-name {
            color: #142238;
            font-weight: bold;
        }

        .customer-avatar {
            display: inline-flex;
            width: 35px;
            height: 35px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f8f0df;
            color: #a77d35;
            font-weight: bold;
            margin-right: 9px;
            vertical-align: middle;
        }

        .customer-address {
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .action-button {
            display: inline-block;
            padding: 8px 11px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .view-button {
            background: #e8eff7;
            color: #294c73;
        }

        .edit-button {
            background: #fff2d9;
            color: #93651c;
        }

        .delete-button {
            background: #fde8e8;
            color: #b52d36;
        }

        .view-button:hover {
            background: #d6e4f2;
        }

        .edit-button:hover {
            background: #f5dfb4;
        }

        .delete-button:hover {
            background: #f8d1d1;
        }

        .delete-form {
            margin: 0;
        }

        .success-message {
            background: #e5f7ec;
            color: #237443;
            border: 1px solid #b8e5c7;
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .empty-message {
            text-align: center;
            padding: 35px;
            color: #718096;
        }

        .pagination-container {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 600px) {
            .page-container {
                padding: 28px 14px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .table-card {
                padding: 14px;
            }

            .summary-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.navigation')

    <main class="page-container">

        <div class="page-heading">
            <h1>Customer Management</h1>

            <p>
                Manage registered customers and their account information.
            </p>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="summary-card">
            <div>
                <span>Customer Management</span>
                <br>
                <strong>Registered Customers</strong>
            </div>

            <div>
                <span>Current Page Records</span>
                <br>
                <strong>{{ $customers->count() }}</strong>
            </div>
        </div>

        <div class="table-card">

            <div class="table-heading">
                Customer Directory
            </div>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($customers as $customer)

                            <tr>

                                <td>{{ $customer->id }}</td>

                                <td>
                                    <span class="customer-avatar">
                                        {{ strtoupper(substr($customer->user->name, 0, 1)) }}
                                    </span>

                                    <span class="customer-name">
                                        {{ $customer->user->name }}
                                    </span>
                                </td>

                                <td>{{ $customer->user->email }}</td>

                                <td>{{ $customer->phone }}</td>

                                <td class="customer-address">
                                    {{ $customer->address }}
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('customers.show', $customer->id) }}"
                                           class="action-button view-button">
                                            View
                                        </a>

                                        <a href="{{ route('customers.edit', $customer->id) }}"
                                           class="action-button edit-button">
                                            Edit
                                        </a>

                                        <form action="{{ route('customers.destroy', $customer->id) }}"
                                              method="POST"
                                              class="delete-form"
                                              onsubmit="return confirm('Are you sure you want to delete this customer?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-button delete-button">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-message">
                                    No customers have registered yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination-container">
                {{ $customers->links() }}
            </div>

        </div>

    </main>

</body>
</html>
