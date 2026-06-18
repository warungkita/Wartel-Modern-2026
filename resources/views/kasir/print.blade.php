<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Receipt</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            width: 58mm; /* standard 58mm thermal receipt paper */
            margin: 0;
            padding: 10px 10px;
            color: #000;
            box-sizing: border-box;
        }
        .center { text-align: center; }
        .header { font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .sub-header { font-size: 10px; margin-bottom: 10px; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .date-time { font-size: 10px; text-align: center; margin-bottom: 10px; }
        .voucher-title { font-weight: bold; font-size: 11px; text-align: center; margin-bottom: 8px; text-transform: uppercase; }
        .voucher-code-box { 
            background: #000; 
            color: #fff; 
            padding: 10px 0; 
            text-align: center; 
            font-size: 18px; 
            font-weight: bold; 
            border-radius: 4px;
            margin-bottom: 15px; 
            letter-spacing: 2px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .row { display: flex; justify-content: space-between; margin-bottom: 6px; }
        .footer { text-align: center; font-size: 10px; font-weight: bold; margin-bottom: 5px; }
        .footer-desc { text-align: center; font-size: 9px; font-style: italic; margin-bottom: 15px; }
        .cut-line { text-align: center; font-size: 9px; color: #555; }
    </style>
</head>
<body>
    <div class="center header">ALFATTAH TEL</div>
    <div class="center sub-header">Ponpes Al-Fattah Cirebon</div>
    
    <div class="divider"></div>
    
    <div class="date-time">{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
    
    <div class="voucher-title">Voice Voucher</div>
    
    <div class="voucher-code-box">
        {{ $transaction->voucher->code }}
    </div>
    
    <div class="row">
        <span>Durasi</span>
        <span>{{ $transaction->voucher->total_duration_minutes }} Menit</span>
    </div>
    <div class="row">
        <span>Santri</span>
        <span>{{ $transaction->santri->name ?? '-' }}</span>
    </div>
    <div class="row">
        <span>Harga</span>
        <span>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
    </div>
    
    <div class="divider"></div>
    
    <div class="footer">TERIMA KASIH</div>
    <div class="footer-desc">Simpan struk ini sebagai bukti tidak sah jika hilang.</div>
    
    <!-- <div class="cut-line">- - - - - potong disini - - - - -</div> -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Allow CSS to load
            setTimeout(() => {
                window.print();
                setTimeout(() => window.close(), 500);
            }, 500);
        });
    </script>
</body>
</html>
