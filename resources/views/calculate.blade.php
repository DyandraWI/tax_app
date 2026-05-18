<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Calculator — PT. XYZ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 500px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .form-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        @if ($errors->any())
        input[type="text"] {
            border-color: #007bff;
        }
        @endif
        button {
            padding: 12px 20px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            white-space: nowrap;
        }
        button:hover {
            background-color: #e0e0e0;
        }
        .error-message {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }
        .result-message {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tax Calculator</h1>

        {{-- FORM: Action ke POST /calculate --}}
        <form method="POST" action="/calculate">
            @csrf
            <div class="form-group">
                <input
                    type="text"
                    name="income"
                    placeholder="Enter Income Value"
                    value="{{ old('income') }}"
                >
                <button type="submit">Calculate Tax</button>
            </div>
        </form>

        @if ($errors->any())
            <p class="error-message">Income must be positive and numerical</p>
        @endif

        @isset($tax)
            <p class="result-message">Tax is {{ number_format($tax, 0, '.', '') }}</p>
        @endisset
    </div>
</body>
</html>