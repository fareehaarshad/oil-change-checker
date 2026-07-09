<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oil Change Checker</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 40px;
            width: 100%;
            max-width: 480px;
        }

        h1 { font-size: 1.5rem; font-weight: 700; margin-bottom: 8px; }
        .subtitle { color: #666; font-size: 0.9rem; margin-bottom: 32px; }
        .field { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.15s;
        }

        input:focus { outline: none; border-color: #3b82f6; }
        input.is-invalid { border-color: #ef4444; }
        .error { color: #ef4444; font-size: 0.8rem; margin-top: 5px; }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.15s;
        }

        .btn:hover { background: #333; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Oil Change Checker</h1>
        <p class="subtitle">Please enter your odometer readings to find out if your car is due for an oil change</p>

        <form action="{{ route('check') }}" method="POST" novalidate>
            @csrf

            <div class="field">
                <label for="current_odometer">Current Odometer (km)</label>
                <input
                    type="number"
                    id="current_odometer"
                    name="current_odometer"
                    value="{{ old('current_odometer') }}"
                    min="0"
                    class="{{ $errors->has('current_odometer') ? 'is-invalid' : '' }}"
                >
                @error('current_odometer')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="previous_odometer">Odometer at Previous Oil Change (km)</label>
                <input
                    type="number"
                    id="previous_odometer"
                    name="previous_odometer"
                    value="{{ old('previous_odometer') }}"
                    min="0"
                    class="{{ $errors->has('previous_odometer') ? 'is-invalid' : '' }}"
                >
                @error('previous_odometer')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="previous_oil_change_date">Date of Previous Oil Change</label>
                <input
                    type="date"
                    id="previous_oil_change_date"
                    name="previous_oil_change_date"
                    value="{{ old('previous_oil_change_date') }}"
                    max="{{ now()->subDay()->format('Y-m-d') }}"
                    class="{{ $errors->has('previous_oil_change_date') ? 'is-invalid' : '' }}"
                >
                @error('previous_oil_change_date')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn">Check Oil Change</button>
        </form>
    </div>
</body>
</html>