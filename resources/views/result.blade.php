<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oil Change Result</title>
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

        .verdict { border-radius: 8px; padding: 20px 24px; margin-bottom: 32px; }
        .verdict.due { background: #fef2f2; border: 1.5px solid #fca5a5; }
        .verdict.not-due { background: #f0fdf4; border: 1.5px solid #86efac; }
        .verdict-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 4px; }
        .verdict.due .verdict-title { color: #dc2626; }
        .verdict.not-due .verdict-title { color: #16a34a; }
        .verdict-detail { font-size: 0.875rem; color: #555; }

        h2 {
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 14px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .details {
            border: 1.5px solid #e5e5e5;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        .detail-row:not(:last-child) { border-bottom: 1px solid #f0f0f0; }
        .detail-label { color: #666; }
        .detail-value { font-weight: 600; }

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
            text-align: center;
            text-decoration: none;
            transition: background 0.15s;
        }

        .btn:hover { background: #333; }
    </style>
</head>
<body>
    <div class="card">

        @if ($oilCheck->isDue())
            <div class="verdict due">
                <div class="verdict-title">Oil change due</div>
                <p class="verdict-detail">
                    @if ($oilCheck->kmSinceLastOilChange() > 5000 && $oilCheck->monthsSinceLastOilChange() > 6)
                        It has been {{ $oilCheck->kmSinceLastOilChange() }} km and
                        {{ $oilCheck->monthsSinceLastOilChange() }} months since your last oil change
                    @elseif ($oilCheck->kmSinceLastOilChange() > 5000)
                        It has been {{ $oilCheck->kmSinceLastOilChange() }} km since your last oil change
                    @else
                        It has been {{ $oilCheck->monthsSinceLastOilChange() }} months since your last oil change
                    @endif
                </p>
            </div>
        @else
            <div class="verdict not-due">
                <div class="verdict-title">No oil change needed yet</div>
                <p class="verdict-detail">
                    It has been {{ $oilCheck->kmSinceLastOilChange() }} km and
                    {{ $oilCheck->monthsSinceLastOilChange() }} months since your last oil change
                </p>
            </div>
        @endif

        <h2>Details</h2>

        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Current odometer</span>
                <span class="detail-value">{{ number_format($oilCheck->current_odometer) }} km</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Odometer at last oil change</span>
                <span class="detail-value">{{ number_format($oilCheck->previous_odometer) }} km</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date of last oil change</span>
                <span class="detail-value">{{ $oilCheck->previous_oil_change_date->format('F j, Y') }}</span>
            </div>
        </div>

        <a href="{{ route('form') }}" class="btn">Check Another Car</a>

    </div>
</body>
</html>