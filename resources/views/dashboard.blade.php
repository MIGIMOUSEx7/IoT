<!DOCTYPE html>
<html>
<head>
    <title>Water Level Monitor</title>
    <meta http-equiv="refresh" content="5">
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f0f2f5; }
        h2 { text-align: center; color: #333; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid #ddd; }
        th { background-color: #333; color: white; }
        
        .low { background-color: #4CAF50; color: white; font-weight: bold; }
        .medium { background-color: #FFC107; color: black; font-weight: bold; }
        .high { background-color: #F44336; color: white; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Live Water Level Dashboard</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Value</th>
                <th>Status</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($levels as $level)
                @php
                    $class = 'low';
                    $status = 'LOW';
                    if($level->value > 500) { $class = 'medium'; $status = 'MEDIUM'; }
                    if($level->value > 800) { $class = 'high'; $status = 'HIGH'; }
                @endphp
                <tr>
                    <td>{{ $level->id }}</td>
                    <td>{{ $level->value }}</td>
                    <td class="{{ $class }}">{{ $status }}</td>
                    <td>{{ $level->created_at->diffForHumans() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>