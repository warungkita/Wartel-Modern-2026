<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class KasirTransactionExport implements WithEvents, ShouldAutoSize
{
    protected int $userId;
    protected ?string $dateFrom;
    protected ?string $dateTo;
    protected ?string $search;
    protected string $operatorName;

    public function __construct(int $userId, ?string $dateFrom = null, ?string $dateTo = null, ?string $search = null, string $operatorName = '')
    {
        $this->userId = $userId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->search = $search;
        $this->operatorName = $operatorName;
    }

    protected function getData()
    {
        $query = Transaction::with(['user', 'santri', 'voucher'])
            ->where('user_id', $this->userId)
            ->latest();

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('santri', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhereHas('voucher', function ($q2) use ($search) {
                    $q2->where('code', 'like', "%{$search}%");
                });
            });
        }

        return $query->get();
    }

    protected function formatTanggalIndo(?string $date): string
    {
        if (!$date) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $carbon = Carbon::parse($date);
        return $carbon->day . ' ' . $bulan[$carbon->month] . ' ' . $carbon->year;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $transactions = $this->getData();
                $lastCol = 'I';

                // === HEADER SECTION ===
                // Row 1: Title
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'Laporan Transaksi');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setUnderline(true);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Row 2: Institution
                $sheet->mergeCells("A2:{$lastCol}2");
                $sheet->setCellValue('A2', 'Wartel Digital Pesantren Al Fattah Cirebon');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Row 3: Period
                $sheet->mergeCells("A3:{$lastCol}3");
                $periodeFrom = $this->dateFrom ? $this->formatTanggalIndo($this->dateFrom) : '-';
                $periodeTo = $this->dateTo ? $this->formatTanggalIndo($this->dateTo) : '-';
                if ($this->dateFrom && $this->dateTo) {
                    $periode = "Periode : {$periodeFrom} S/D {$periodeTo}";
                } elseif ($this->dateFrom) {
                    $periode = "Periode : Dari {$periodeFrom}";
                } elseif ($this->dateTo) {
                    $periode = "Periode : Sampai {$periodeTo}";
                } else {
                    $periode = "Periode : Semua Data";
                }
                $sheet->setCellValue('A3', $periode);
                $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(10);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Row 4: empty spacer
                $headerRow = 5;

                // === TABLE HEADER ===
                $headers = ['No', 'Tanggal', 'Jam', 'Kode Voucher', 'Durasi Voucher (Menit)', 'Nama Santri', 'Kelas', 'Kasir', 'Harga (Rp)'];
                $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];

                foreach ($headers as $i => $header) {
                    $sheet->setCellValue($columns[$i] . $headerRow, $header);
                }

                $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '2F3B8E'],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // === DATA ROWS ===
                $dataStartRow = $headerRow + 1;
                $no = 0;
                $totalAmount = 0;

                foreach ($transactions as $trx) {
                    $no++;
                    $row = $dataStartRow + $no - 1;

                    $sheet->setCellValue("A{$row}", $no);
                    $sheet->setCellValue("B{$row}", $trx->created_at ? $trx->created_at->timezone('Asia/Jakarta')->format('d/m/Y') : '-');
                    $sheet->setCellValue("C{$row}", $trx->created_at ? $trx->created_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-');
                    $sheet->setCellValue("D{$row}", $trx->voucher->code ?? 'N/A');
                    $sheet->setCellValue("E{$row}", $trx->voucher->total_duration_minutes ?? 0);
                    $sheet->setCellValue("F{$row}", $trx->santri->name ?? 'Terhapus');
                    $sheet->setCellValue("G{$row}", $trx->santri->kelas ?? '-');
                    $sheet->setCellValue("H{$row}", $trx->user->name ?? 'Terhapus');
                    $sheet->setCellValue("I{$row}", $trx->amount);
                    $sheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode('#,##0');

                    $totalAmount += $trx->amount;
                }

                $lastDataRow = $dataStartRow + $no - 1;
                if ($no === 0) {
                    $lastDataRow = $dataStartRow;
                }

                // Borders for data area
                if ($no > 0) {
                    $sheet->getStyle("A{$headerRow}:{$lastCol}{$lastDataRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                    ]);
                }

                // === TOTAL ROW ===
                $totalRow = $lastDataRow + 2;
                $sheet->mergeCells("A{$totalRow}:H{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'Total');
                $sheet->getStyle("A{$totalRow}")->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->setCellValue("I{$totalRow}", $totalAmount);
                $sheet->getStyle("I{$totalRow}")->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle("I{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("I{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // === SIGNATURE SECTION ===
                $signRow = $totalRow + 2;
                $sheet->mergeCells("F{$signRow}:{$lastCol}{$signRow}");
                $sheet->setCellValue("F{$signRow}", 'Cirebon, ' . $this->formatTanggalIndo(now()->format('Y-m-d')));
                $sheet->getStyle("F{$signRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $signRow2 = $signRow + 1;
                $sheet->mergeCells("F{$signRow2}:{$lastCol}{$signRow2}");
                $sheet->setCellValue("F{$signRow2}", 'Mengetahui,');
                $sheet->getStyle("F{$signRow2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Signature space
                $signRow3 = $signRow2 + 4;
                $sheet->mergeCells("F{$signRow3}:{$lastCol}{$signRow3}");
                $sheet->setCellValue("F{$signRow3}", '(' . ($this->operatorName ?: 'Operator yang membuat laporan') . ')');
                $sheet->getStyle("F{$signRow3}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Column widths
                $sheet->getColumnDimension('A')->setWidth(5);
                $sheet->getColumnDimension('B')->setWidth(14);
                $sheet->getColumnDimension('C')->setWidth(12);
                $sheet->getColumnDimension('D')->setWidth(16);
                $sheet->getColumnDimension('E')->setWidth(22);
                $sheet->getColumnDimension('F')->setWidth(18);
                $sheet->getColumnDimension('G')->setWidth(10);
                $sheet->getColumnDimension('H')->setWidth(16);
                $sheet->getColumnDimension('I')->setWidth(14);

                // Default font
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);
            },
        ];
    }
}
