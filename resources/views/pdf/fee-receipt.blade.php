<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt</title>
    <style>
        body { font-family: sans-serif; color: #1e293b; line-height: 1.5; margin: 0; padding: 20px; }
        .receipt-header { text-align: center; margin-bottom: 2rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 1rem; }
        .receipt-header h1 { margin: 0; color: #0f172a; font-size: 1.5rem; }
        .receipt-header p { margin: 4px 0; color: #64748b; font-size: 0.9rem; }
        .details-box { margin-bottom: 1.5rem; }
        .details-box table { width: 100%; border-collapse: collapse; }
        .details-box td { padding: 8px 0; font-size: 0.95rem; }
        .table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; font-size: 0.9rem; }
        .table th { background: #f1f5f9; color: #334155; }
        .total-row { font-weight: bold; background: #f8fafc; }
    </style>
</head>
<body>
    <div class="receipt-header">
        <h1>{{ $school->school_name }}</h1>
        <p>{{ $school->motto ?? 'Official Payment Receipt' }}</p>
    </div>

    <div class="details-box">
        <table>
            <tr>
                <td><strong>Student Name:</strong> {{ $fee->student->name }}</td>
                <td><strong>Date:</strong> {{ date('M d, Y') }}</td>
            </tr>
            <tr>
                <td><strong>Receipt ID:</strong> #REC-{{ $fee->id }}</td>
                <td><strong>Status:</strong> {{ strtoupper($fee->status) }}</td>
            </tr>
        </table>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Total Amount</th>
                <th>Amount Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $fee->title }}</td>
                <td>{{ number_format($fee->amount, 2) }}</td>
                <td>{{ number_format($fee->amount_paid, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2" style="text-align: right;">Remaining Balance:</td>
                <td>{{ number_format($fee->amount - $fee->amount_paid, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>