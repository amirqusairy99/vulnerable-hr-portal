<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ ucfirst($type) }} report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        p.sub { color: #667085; margin: 0 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e3e6ea; padding: 6px; text-align: left; }
        th { background: #f1f3f5; font-size: 10px; text-transform: uppercase; }
    </style>
</head>
<body>
    <h1>Northwind Holdings Sdn Bhd</h1>
    <p class="sub">{{ ucfirst($type) }} report — generated {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            @if($type === 'claims')
                <tr><th>Employee</th><th>Title</th><th>Category</th><th>Amount</th><th>Status</th><th>Date</th></tr>
            @else
                <tr><th>Employee</th><th>Type</th><th>Start</th><th>End</th><th>Days</th><th>Status</th></tr>
            @endif
        </thead>
        <tbody>
            @foreach($rows as $row)
                @if($type === 'claims')
                    <tr><td>{{ $row->user->name }}</td><td>{{ $row->title }}</td><td>{{ $row->category }}</td><td>RM {{ number_format($row->amount, 2) }}</td><td>{{ $row->status }}</td><td>{{ $row->expense_date?->format('d/m/Y') }}</td></tr>
                @else
                    <tr><td>{{ $row->user->name }}</td><td>{{ $row->type }}</td><td>{{ $row->start_date?->format('d/m/Y') }}</td><td>{{ $row->end_date?->format('d/m/Y') }}</td><td>{{ $row->days }}</td><td>{{ $row->status }}</td></tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
