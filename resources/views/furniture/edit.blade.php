
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Furniture | FurniStay</title>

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
            margin-bottom: 30px;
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
            margin: 0;
            line-height: 1.6;
        }

        .current-item {
            background: #f8f5ed;
            border-left: 4px solid #c49a52;
            padding: 15px 18px;
            margin-bottom: 25px;
            border-radius: 6px;
        }

        .current-item strong {
            color: #142238;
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

        input,
        textarea {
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

        input:focus,
        textarea:focus {
            border-color: #c49a52;
            box-shadow: 0 0 0 3px rgba(196, 154, 82, 0.13);
        }

        textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.6;
        }

        .input-help {
            display: block;
            color: #8994a3;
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
                <h1>Edit Furniture</h1>

                <p>
                    Update the furniture information in your FurniStay inventory.
                    Make the necessary changes below.
                </p>
            </div>

            <div class="current-item">
                Currently editing:
                <strong>{{ $furniture->name }}</strong>
                (ID: {{ $furniture->id }})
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

            <form action="{{ route('furniture.update', $furniture->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">
                        Furniture Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $furniture->name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="description">
                        Description <span class="required">*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        required
                    >{{ old('description', $furniture->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="price">
                        Price (RWF) <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        step="0.01"
                        min="0"
                        value="{{ old('price', $furniture->price) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="quantity">
                        Available Quantity <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="0"
                        value="{{ old('quantity', $furniture->quantity) }}"
                        required
                    >

                    <span class="input-help">
                        Enter the updated number of available items.
                    </span>
                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-button">
                        Update Furniture
                    </button>

                    <a href="{{ route('furniture.index') }}"
                       class="back-button">
                        Back to Furniture
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
