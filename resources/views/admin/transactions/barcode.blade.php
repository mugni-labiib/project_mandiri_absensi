<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Pembayaran - {{ $transaction->user->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            max-width: 650px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        .company-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 36px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 5px 0;
            color: #718096;
            font-size: 16px;
        }
        .date-badge {
            display: inline-block;
            background: #e2e8f0;
            color: #4a5568;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 10px;
        }
        .transaction-details {
            background: #f7fafc;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
            border-left: 4px solid #667eea;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .detail-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }
        .detail-value {
            color: #2d3748;
            font-size: 14px;
            font-weight: 500;
        }
        .amount-highlight {
            font-size: 18px;
            color: #38a169;
            font-weight: 700;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-completed {
            background: #c6f6d5;
            color: #22543d;
        }
        .status-pending {
            background: #fef5e7;
            color: #744210;
        }
        .status-failed {
            background: #fed7d7;
            color: #742a2a;
        }
        .barcode-section {
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border-radius: 12px;
            border: 2px dashed #cbd5e0;
        }
        .barcode-title {
            font-size: 16px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 20px;
        }
        .barcode {
            max-width: 100%;
            height: auto;
            margin: 20px 0;
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.1));
        }
        .barcode-text {
            font-size: 14px;
            margin-top: 15px;
            font-family: 'Courier New', monospace;
            letter-spacing: 3px;
            color: #2d3748;
            font-weight: 600;
            background: white;
            padding: 10px 20px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
        }
        .footer p {
            margin: 5px 0;
            font-size: 13px;
        }
        .transaction-id {
            background: #edf2f7;
            color: #4a5568;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }
        @media print {
            body {
                padding: 0;
                background: white;
            }
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            .container::before {
                display: none;
            }
        }
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            .header h1 {
                font-size: 24px;
            }
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-logo">A</div>
            <h1>Slip Pembayaran Gaji</h1>
            <p>Sistem Absensi Karyawan</p>
            <div class="date-badge">📅 {{ date('d/m/Y H:i') }}</div>
        </div>

        <div class="transaction-details">
            <div class="detail-row">
                <span class="detail-label">👤 Nama Karyawan:</span>
                <span class="detail-value">{{ $transaction->user->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📧 Email:</span>
                <span class="detail-value">{{ $transaction->user->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">💰 Jumlah Pembayaran:</span>
                <span class="detail-value amount-highlight">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📅 Tanggal Pembayaran:</span>
                <span class="detail-value">{{ $transaction->payment_date->format('d/m/Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">📊 Status:</span>
                <span class="status-badge
                    @if($transaction->status == 'completed') status-completed
                    @elseif($transaction->status == 'pending') status-pending
                    @else status-failed @endif">
                    {{ $transaction->status == 'completed' ? '✓ Selesai' : ($transaction->status == 'pending' ? '⏳ Menunggu' : '✗ Gagal') }}
                </span>
            </div>
            @if($transaction->description)
            <div class="detail-row">
                <span class="detail-label">📝 Keterangan:</span>
                <span class="detail-value">{{ $transaction->description }}</span>
            </div>
            @endif
        </div>

        <div class="barcode-section">
            <div class="barcode-title">🔍 Scan Barcode untuk Verifikasi</div>
            <img src="data:image/png;base64,{{ base64_encode($barcode) }}" alt="Barcode" class="barcode">
            <div class="barcode-text">{{ $transaction->barcode }}</div>
        </div>

        <div class="footer">
            <p>🛡️ Barcode ini digunakan untuk verifikasi pembayaran transfer</p>
            <p>💳 Pastikan barcode terbaca dengan jelas saat melakukan pembayaran</p>
            <div class="transaction-id">ID: {{ $transaction->id }}</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
