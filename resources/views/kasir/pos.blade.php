<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Wartel Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Tom Select for Autocomplete -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.default.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #0f1525;
            --bg-sidebar: #0a0e1a;
            --bg-right: #0a0e1a;
            --bg-card: #1e2538;
            --text-main: #ffffff;
            --text-muted: #8492a6;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --danger: #ef4444;
            --border-color: #2a3449;
            --card-hover: #273146;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* LEFT SIDEBAR */
        .sidebar-left {
            width: 80px;
            background-color: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 0;
            border-right: 1px solid var(--border-color);
            justify-content: space-between;
        }

        .sidebar-left .top-icons, .sidebar-left .bottom-icons {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .nav-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 20px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-icon:hover {
            color: var(--text-main);
            background-color: var(--bg-card);
        }

        .nav-icon.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        /* MAIN CONTENT AREA */
        .main-content {
            flex: 1;
            padding: 32px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
        }

        .header-left h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .header-left h1 span.highlight {
            color: var(--primary);
        }

        .header-left .date-status {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .search-container {
            position: relative;
        }

        .search-container i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-container input {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: white;
            padding: 12px 16px 12px 40px;
            border-radius: 8px;
            font-size: 14px;
            width: 300px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-container input:focus {
            border-color: var(--primary);
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            overflow-x: auto;
            padding-bottom: 8px; 
            scrollbar-width: none;
        }
        .filters::-webkit-scrollbar { display: none; }

        .filter-btn {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .filter-btn:hover {
            border-color: var(--text-muted);
            color: white;
        }

        .filter-btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .voucher-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .voucher-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 24px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .voucher-card:hover {
            border-color: var(--primary);
            background-color: var(--card-hover);
            transform: translateY(-2px);
        }

        .voucher-card.selected {
            border-color: var(--primary);
            background-color: rgba(59, 130, 246, 0.1);
            box-shadow: 0 0 0 1px var(--primary);
        }

        .voucher-card .icon-badge {
            position: absolute;
            top: 24px;
            right: 24px;
            background-color: rgba(0, 0, 0, 0.2);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .voucher-icon {
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 20px;
        }

        .voucher-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .voucher-desc {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 24px;
            flex-grow: 1;
        }

        .voucher-price {
            font-size: 20px;
            font-weight: 800;
            color: white;
        }
        
        .stock-badge {
            display: inline-block;
            margin-left: 8px;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 4px;
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            vertical-align: middle;
        }

        /* RIGHT CONSOLE */
        .right-console {
            width: 380px;
            background-color: var(--bg-right);
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            padding: 32px 24px;
            height: 100%;
        }

        .console-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            font-size: 20px;
            font-weight: 700;
        }

        .console-header i {
            color: var(--primary);
        }

        .input-group {
            margin-bottom: 24px;
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .santri-select-container {
            position: relative;
        }
        
        .santri-select {
            width: 100%;
            background-color: transparent !important;
            border: 1px solid var(--border-color);
            color: white;
            padding: 16px;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            appearance: none;
            outline: none;
            cursor: pointer;
        }

        .santri-select:focus {
            border-color: var(--primary);
        }

        .santri-select-container::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .selected-item-card {
            background-color: var(--bg-main);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid var(--primary);
            display: none;
        }
        
        .selected-item-card.active {
            display: flex;
        }

        .selected-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .selected-left i {
            color: var(--primary);
            font-size: 18px;
        }

        .selected-name {
            font-weight: 700;
            font-size: 14px;
        }

        .selected-time {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .selected-price {
            font-weight: 800;
            font-size: 14px;
            color: white;
        }

        .selected-cancel {
            color: var(--danger);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            margin-left: 10px;
        }

        .empty-selection {
            background-color: rgba(255,255,255,0.02);
            border: 1px dashed var(--border-color);
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: auto;
        }

        .summary-box {
            background-color: var(--bg-main);
            border-radius: 16px;
            padding: 24px;
            margin-top: 24px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .summary-row.total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            color: white;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 0;
            align-items: center;
        }

        .summary-row.total .total-price {
            font-size: 24px;
            color: var(--primary);
            font-weight: 800;
        }

        .btn-confirm {
            background-color: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-confirm:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .btn-confirm:disabled {
            background-color: var(--border-color);
            color: var(--text-muted);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Notifications */
        .notification-area {
            position: absolute;
            top: 20px;
            right: 400px;
            z-index: 1000;
        }

        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
        }
        
        @keyframes slideIn {
            from { transform: translateX(20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .alert-success { background: rgba(16, 185, 129, 0.9); color: white; border-left: 4px solid #10b981; }
        .alert-error { background: rgba(239, 68, 68, 0.9); color: white; border-left: 4px solid #ef4444; }

        #pos-form { display: none; }

        /* TomSelect Dark Theme overrides */
        .ts-wrapper.santri-select,
        .ts-wrapper.santri-select.single .ts-control,
        .ts-wrapper.santri-select .ts-control,
        .ts-wrapper.santri-select.has-items .ts-control {
            background: transparent !important;
            background-color: transparent !important;
            border: 1px solid var(--border-color);
            color: white;
            padding: 16px;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            min-height: auto;
            display: flex;
            align-items: center;
        }
        .ts-wrapper.santri-select.single .ts-control::after {
            border-color: var(--text-muted) transparent transparent transparent;
            border-width: 5px 5px 0 5px;
            right: 16px;
        }
        .ts-wrapper.santri-select.focus .ts-control {
            border-color: var(--primary);
            box-shadow: 0 0 0 1px var(--primary);
        }
        .ts-wrapper.santri-select .ts-dropdown {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
            font-size: 14px;
            margin-top: 4px;
        }
        .ts-wrapper.santri-select .ts-dropdown .option {
            padding: 12px 16px;
            color: var(--text-muted);
        }
        .ts-wrapper.santri-select .ts-dropdown .option:hover,
        .ts-wrapper.santri-select .ts-dropdown .active {
            background-color: var(--primary);
            color: white;
        }
        .ts-wrapper.santri-select .ts-control input,
        .ts-wrapper.santri-select.has-items .ts-control .item {
            color: white !important;
            font-size: 14px;
        }
        /* Hide original arrow and handle from container since TS brings its own */
        .santri-select-container::after { display: none; }
    </style>
</head>
<body>

    @if(session('success'))
        <div class="notification-area">
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="notification-area">
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        </div>
    @endif

    <!-- LEFT SIDEBAR -->
    <div class="sidebar-left">
        <div class="top-icons">
            <a href="{{ route('kasir.dashboard') }}" class="nav-icon" title="Dashboard Kasir"><i class="fas fa-home"></i></a>
            <!-- Keep POS as active icon since we are in POS -->
            <a href="{{ route('kasir.pos.index') }}" class="nav-icon active" title="POS / Penjualan"><i class="fas fa-headset"></i></a>
            <a href="{{ route('kasir.transactions.index') }}" class="nav-icon" title="Riwayat"><i class="fas fa-history"></i></a>
            <a href="{{ route('kasir.password.edit') }}" class="nav-icon" title="Ubah Password"><i class="fas fa-key"></i></a>
        </div>
        <div class="bottom-icons">
            <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-icon" style="background: none; border: none;" title="Keluar">
                    <i class="fas fa-power-off"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <h1>Wartel <span class="highlight">Digital</span></h1>
                <div class="date-status" id="current-date-time">
                    <!-- Updated via JS -->
                    SELASA, 3 MAR, 10.01.23 | STATUS: ONLINE
                </div>
            </div>
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="search-input" placeholder="Cari layanan...">
            </div>
        </div>

        <div class="filters">
            <button class="filter-btn active" data-filter="all">Semua Layanan</button>
            <button class="filter-btn" data-filter="wifi">Voucher WiFi</button>
            <button class="filter-btn" data-filter="nelpon">Paket Nelpon</button>
        </div>

        <div class="voucher-grid" id="voucher-grid">
            @forelse($voucherPackages as $package)
                @php
                    $icon = 'fa-wifi';
                    $category = 'wifi';
                    $badge = 'WiFi';
                    $desc = 'Akses internet cepat';
                    
                    if ($package['duration'] < 60) {
                        $icon = 'fa-phone-alt';
                        $category = 'nelpon';
                        $badge = 'Nelpon';
                        $desc = 'Semua Operator Lokal';
                    }
                    
                    // Simple check if it's international package (Mock data logic)
                    if (false) {
                         $icon = 'fa-globe';
                         $category = 'global';
                         $badge = 'Global';
                         $desc = 'Akses SLI Premium';
                    }
                    
                    if ($package['duration'] >= 1440) {
                        $desc = 'Akses seharian penuh';
                    } elseif ($package['duration'] >= 300) {
                        $desc = 'Hemat untuk nugas';
                    } elseif ($package['duration'] == 60) {
                        $desc = 'Unlimited Speed 10mbps';
                    }
                    
                    $firstVoucherId = $package['vouchers'][0];
                    $labelName = $badge . ' ' . ($package['duration'] >= 60 ? ($package['duration']/60).' Jam' : $package['duration'].'m');
                @endphp
                <div class="voucher-card" data-category="{{ $category }}" data-voucher-id="{{ $firstVoucherId }}" data-price="{{ $package['price'] }}" data-name="{{ $labelName }}">
                    <i class="fas {{ $icon }} voucher-icon"></i>
                    <div class="icon-badge">{{ $badge }}</div>
                    <div class="voucher-name">{{ $labelName }} <span class="stock-badge">Stok: {{ $package['stock'] }}</span></div>
                    <div class="voucher-desc">{{ $desc }}</div>
                    <div class="voucher-price">Rp {{ number_format($package['price'], 0, ',', '.') }}</div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; color: var(--text-muted); padding: 40px;">
                    <i class="fas fa-box-open" style="font-size: 40px; margin-bottom: 16px; opacity: 0.5;"></i>
                    <p>Tidak ada voucher yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- RIGHT CONSOLE -->
    <div class="right-console">
        <div class="console-header">
            <i class="fas fa-terminal"></i> Konsol Transaksi
        </div>

        <div class="input-group">
            <label>Data Santri</label>
            <div class="santri-select-container">
                <select id="santri-select" class="santri-select">
                    <option value="" disabled selected>Masukan Nomor/ID...</option>
                    @foreach($santris as $santri)
                        <option value="{{ $santri->id }}">{{ $santri->name }} ({{ $santri->kelas ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="empty-selection" class="empty-selection">
            Pilih layanan voucher di sebelah kiri untuk ditambahkan ke keranjang.
        </div>

        <div id="selected-item" class="selected-item-card">
            <div class="selected-left">
                <i class="fas fa-wifi" id="selected-icon"></i>
                <div>
                    <div class="selected-name" id="selected-name">WIFI 5 Jam</div>
                    <div class="selected-time" id="selected-desc">00.00.00</div>
                </div>
            </div>
            <div style="display: flex; align-items: center;">
                <div class="selected-price" id="selected-price">Rp 10.000</div>
                <div class="selected-cancel" id="btn-remove-item" title="Batal"><i class="fas fa-times"></i></div>
            </div>
        </div>

        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="summary-subtotal">Rp 0</span>
            </div>
            <div class="summary-row">
                <span>Biaya layanan</span>
                <span id="summary-fee">Rp {{ number_format($sessionFee, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total">
                <span>Total Pembayaran</span>
                <span class="total-price" id="summary-total">Rp 0</span>
            </div>
        </div>

        <button class="btn-confirm" id="btn-submit" disabled>
            <i class="fas fa-print"></i> KONFIRMASI & CETAK
        </button>
    </div>

    <!-- Hidden Form -->
    <form id="pos-form" action="{{ route('kasir.pos.store') }}" method="POST">
        @csrf
        <input type="hidden" name="santri_id" id="form_santri_id">
        <input type="hidden" name="voucher_id" id="form_voucher_id">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Live Date Time formatting
            const updateTime = () => {
                const now = new Date();
                const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
                const months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
                const str = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]}, ${String(now.getHours()).padStart(2, '0')}.${String(now.getMinutes()).padStart(2, '0')} | STATUS: ONLINE`;
                document.getElementById('current-date-time').innerText = str;
            };
            setInterval(updateTime, 1000);
            updateTime();

            const cards = document.querySelectorAll('.voucher-card');
            const filters = document.querySelectorAll('.filter-btn');
            const searchInput = document.getElementById('search-input');
            const santriSelect = document.getElementById('santri-select');
            
            // Initialize TomSelect for searchable dropdown
            const tomSelect = new TomSelect("#santri-select", {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: "Cari Nama atau Nomor/ID..."
            });
            
            const emptySelection = document.getElementById('empty-selection');
            const selectedItemCard = document.getElementById('selected-item');
            const selectedName = document.getElementById('selected-name');
            const selectedPrice = document.getElementById('selected-price');
            const selectedIcon = document.getElementById('selected-icon');
            
            const summarySubtotal = document.getElementById('summary-subtotal');
            const summaryTotal = document.getElementById('summary-total');
            // Fetch dynamic session fee from backend
            const biayaSesi = {{ $sessionFee }}; 
            
            const btnRemove = document.getElementById('btn-remove-item');
            const btnSubmit = document.getElementById('btn-submit');
            
            const formObj = document.getElementById('pos-form');
            const formSantriId = document.getElementById('form_santri_id');
            const formVoucherId = document.getElementById('form_voucher_id');

            let currentSelectedVoucher = null;

            const formatRupiah = (angka) => {
                return 'Rp ' + parseInt(angka).toLocaleString('id-ID').replace(/,/g, '.');
            };

            filters.forEach(btn => {
                btn.addEventListener('click', () => {
                    filters.forEach(f => f.classList.remove('active'));
                    btn.classList.add('active');
                    const filterValue = btn.getAttribute('data-filter');

                    cards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });

            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                cards.forEach(card => {
                    const name = card.getAttribute('data-name').toLowerCase();
                    if (name.includes(term)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    cards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');

                    const price = parseInt(card.getAttribute('data-price'));
                    currentSelectedVoucher = {
                        id: card.getAttribute('data-voucher-id'),
                        name: card.getAttribute('data-name'),
                        price: price,
                        iconClass: card.querySelector('.voucher-icon').className
                    };

                    updateRightConsole();
                });
            });

            santriSelect.addEventListener('change', () => {
                updateRightConsole();
            });

            btnRemove.addEventListener('click', () => {
                cards.forEach(c => c.classList.remove('selected'));
                currentSelectedVoucher = null;
                updateRightConsole();
            });

            const updateRightConsole = () => {
                if (currentSelectedVoucher) {
                    emptySelection.style.display = 'none';
                    selectedItemCard.classList.add('active');
                    
                    selectedName.innerText = currentSelectedVoucher.name;
                    selectedPrice.innerText = formatRupiah(currentSelectedVoucher.price);
                    selectedIcon.className = currentSelectedVoucher.iconClass.replace('voucher-icon', '');

                    summarySubtotal.innerText = formatRupiah(currentSelectedVoucher.price);
                    
                    // If matched exactly to mockup, add 500
                    const totalPay = currentSelectedVoucher.price + biayaSesi;
                    summaryTotal.innerText = formatRupiah(totalPay); 
                } else {
                    emptySelection.style.display = 'block';
                    selectedItemCard.classList.remove('active');
                    summarySubtotal.innerText = 'Rp 0';
                    summaryTotal.innerText = 'Rp 0';
                }

                validateSubmit();
            };

            const validateSubmit = () => {
                const hasSantri = santriSelect.value !== "";
                const hasVoucher = currentSelectedVoucher !== null;

                if (hasSantri && hasVoucher) {
                    btnSubmit.disabled = false;
                } else {
                    btnSubmit.disabled = true;
                }
            };

            btnSubmit.addEventListener('click', () => {
                formSantriId.value = santriSelect.value;
                formVoucherId.value = currentSelectedVoucher.id;
                formObj.submit();
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> MEMPROSES...';
            });
            
            setTimeout(() => {
                const notifications = document.querySelectorAll('.notification-area .alert');
                notifications.forEach(n => {
                    n.style.opacity = '0';
                    n.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => n.remove(), 500);
                });
            }, 3000);
        });
    </script>
    
    @if(session('print_transaction_id'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                if(confirm('Transaksi sukses! Cetak Struk Voucher?')) {
                    const printUrl = "{{ route('kasir.print', session('print_transaction_id')) }}";
                    window.open(printUrl, 'PRINT_RECEIPT', 'height=600,width=400');
                }
            }, 500);
        });
    </script>
    @endif
</body>
</html>
