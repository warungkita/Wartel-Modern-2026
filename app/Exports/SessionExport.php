<?php

namespace App\Exports;

use App\Models\CallSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SessionExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected ?string $dateFrom;
    protected ?string $dateTo;
    protected ?string $deviceId;

    public function __construct(?string $dateFrom = null, ?string $dateTo = null, ?string $deviceId = null)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->deviceId = $deviceId;
    }

    public function collection()
    {
        $query = CallSession::with(['voucher', 'device', 'santri'])->latest('started_at');

        if ($this->deviceId) {
            $query->where('device_id', $this->deviceId);
        }

        if ($this->dateFrom) {
            $query->whereDate('started_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('started_at', '<=', $this->dateTo);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Santri',
            'Kelas',
            'Tablet',
            'Kode Voucher',
            'Mulai',
            'Selesai',
            'Durasi (menit:detik)',
            'Status',
        ];
    }

    public function map($session): array
    {
        // Determine status text
        if ($session->isActive()) {
            $status = 'Aktif';
        } elseif ($session->end_reason === 'time_up') {
            $status = 'Waktu Habis';
        } elseif ($session->end_reason === 'user_stop') {
            $status = 'Selesai';
        } elseif ($session->end_reason === 'admin_stop') {
            $status = 'Admin Stop';
        } else {
            $status = $session->end_reason ?? '-';
        }

        return [
            $session->id,
            $session->santri ? $session->santri->name : '-',
            $session->santri ? ($session->santri->class ? $session->santri->class->name : '-') : '-',
            $session->device->name ?? '-',
            $session->voucher->code ?? '-',
            $session->started_at ? $session->started_at->format('d/m/Y H:i:s') : '-',
            $session->ended_at ? $session->ended_at->format('d/m/Y H:i:s') : '-',
            gmdate('i:s', $session->duration_seconds ?? 0),
            $status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5'],
                ],
            ],
        ];
    }
}
