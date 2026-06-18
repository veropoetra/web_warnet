<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Warnet</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        h2 {
            text-align: center;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .card {
            padding: 15px;
            border-radius: 10px;
            color: white;
        }
        .aktif {
            background: #28a745;
        }
        .idle {
            background: #6c757d;
        }
        .vip {
            border: 3px solid gold;
        }
        .title {
            font-weight: bold;
            font-size: 18px;
        }
        .info {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Dashboard Operator Warnet</h2>

    <div class="grid">
        @foreach($computers as $pc)
            <div class="card {{ $pc['status'] }} {{ $pc['vip'] ? 'vip' : '' }}">
                <div class="title">{{ $pc['name'] }}</div>

                <div class="info">
                    Status: {{ strtoupper($pc['status']) }}
                </div>

                <div class="info">
                    User: {{ $pc['user'] }}
                </div>

                <div class="info">
                    Billing: {{ $pc['time'] }} menit
                </div>

                @if($pc['vip'])
                    <div class="info">⭐ VIP ROOM</div>
                @endif
            </div>
        @endforeach
    </div>
</div>

</body>
</html>