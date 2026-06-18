@extends('admin.layouts.app')

@section('page-title', 'Manajemen Santri')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    .dataTables_wrapper { padding-top: 1rem; color: var(--text-primary); }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input { 
        background-color: var(--bg-dark); 
        color: var(--text-primary); 
        border: 1px solid var(--border); 
        border-radius: 4px; 
    }
    .dataTables_wrapper .dataTables_filter input { padding: 0.4rem 0.8rem; margin-left: 0.5rem; }
    .dataTables_wrapper .dataTables_length select { padding: 0.2rem; margin: 0 0.25rem; }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter label { color: var(--text-secondary) !important; margin-bottom: 1rem; display: inline-block; }
    .dataTables_wrapper .dataTables_paginate { padding-top: 1rem; }
    .dataTables_wrapper .dataTables_paginate .paginate_button { color: var(--text-secondary) !important; border: 1px solid transparent; border-radius: 6px; padding: 0.5rem 0.75rem; margin-left: 0.25rem; cursor: pointer; }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: rgba(99, 102, 241, 0.1) !important; border-color: var(--primary) !important; color: var(--primary-light) !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--primary) !important; color: white !important; border-color: var(--primary) !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled { color: var(--text-muted) !important; opacity: 0.5; cursor: not-allowed; }
    table.dataTable.no-footer { border-bottom: 1px solid var(--border); }
    table.dataTable thead th, table.dataTable thead td { 
        border-bottom: 1px solid var(--border) !important; 
        padding: 0.75rem 1rem !important; 
        color: var(--text-secondary);
        font-size: 0.75rem;
        background: rgba(99, 102, 241, 0.1) !important;
    }
    table.dataTable tbody tr { background-color: transparent !important; }
    table.dataTable tbody tr:hover, table.dataTable tbody tr.odd, table.dataTable tbody tr.even { background-color: transparent !important; }
    table.dataTable tbody td { 
        border-top: 1px solid var(--border) !important; 
        padding: 1rem 1.25rem !important; /* Increased padding */
        color: var(--text-primary);
        vertical-align: middle;
    }
    table.dataTable tbody tr td:first-child,
    table.dataTable thead tr th:first-child {
        width: 40px; /* Checkbox column width */
        text-align: center;
    }
    /* Fix for DataTables overriding custom CSS */
    .dataTables_wrapper select { appearance: auto; }
</style>
@endsection

@section('content')
<div class="flex justify-between items-center mb-4">
    <div></div>
    <div class="flex gap-2">
        <button type="button" id="btn-bulk-delete" class="btn btn-danger hidden" style="display: none;">
            <i class="fas fa-trash-alt"></i> Hapus Terpilih (<span id="selected-count">0</span>)
        </button>
        <a href="#" onclick="document.getElementById('import-form').classList.toggle('hidden'); return false;" class="btn btn-outline">
            <i class="fas fa-file-excel"></i> Import Excel
        </a>
        <a href="{{ route('admin.santris.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Santri
        </a>
    </div>
</div>

<form id="bulk-delete-form" action="{{ route('admin.santris.bulk-delete') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="ids" id="bulk-delete-ids">
</form>

<div id="import-form" class="card mb-4 hidden" style="max-width: 600px; display: none;">
    <h3 style="margin-bottom: 1rem; font-size: 1.1rem; border-bottom: 1px solid #1e293b; padding-bottom: 0.5rem;">Import Data Santri</h3>
    <p style="margin-bottom: 1rem; color: #94a3b8; font-size: 0.9rem;">
        Format kolom wajib: <strong>nama, username, kelas, tahun_ajaran</strong>. Password akan otomatis diset menjadi <code>@santri123</code>.<br>
        <a href="{{ route('admin.santris.template') }}" style="color: #3b82f6; text-decoration: underline; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-download"></i> Download Template (.xlsx)
        </a>
    </p>
    <form action="{{ route('admin.santris.import') }}" method="POST" enctype="multipart/form-data" class="flex gap-2 items-center">
        @csrf
        <input type="file" name="file" accept=".xlsx,.xls,.csv" class="form-control" style="flex: 1;" required>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

<script>
    // Simple script to toggle hidden class since tailwind 'hidden' or inline display config might differ
    document.querySelector('a[onclick*="import-form"]').addEventListener('click', function(e) {
        e.preventDefault();
        const form = document.getElementById('import-form');
        if (form.style.display === 'none') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    });
</script>

<div class="table-wrapper">
    <table id="santriTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th style="padding: 1rem 1.25rem !important; text-align: center;"><input type="checkbox" id="selectAll"></th>
                <th style="padding: 1rem 1.25rem !important;">Nama</th>
                <th style="padding: 1rem 1.25rem !important;">Username</th>
                <th style="padding: 1rem 1.25rem !important;">Kelas</th>
                <th style="padding: 1rem 1.25rem !important;">Tahun Ajaran</th>
                <th style="padding: 1rem 1.25rem !important;">Status</th>
                <th style="padding: 1rem 1.25rem !important;">Total Sesi</th>
                <th style="padding: 1rem 1.25rem !important;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($santris as $santri)
            <tr>
                <td style="text-align: center;"><input type="checkbox" class="row-checkbox" value="{{ $santri->id }}"></td>
                <td><strong>{{ $santri->name }}</strong></td>
                <td><code style="background:#0f172a;padding:0.2rem 0.5rem;border-radius:4px;font-size:0.8rem;color:#94a3b8;">{{ $santri->username }}</code></td>
                <td>{{ optional($santri->class)->name ?? '-' }}</td>
                <td>{{ optional($santri->academicYear)->name ?? '-' }}</td>
                <td>
                    <span class="badge {{ $santri->status === 'active' ? 'badge-active' : 'badge-disabled' }}">
                        {{ $santri->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td>{{ $santri->sessions_count }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.santris.edit', $santri) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.santris.destroy', $santri) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus santri {{ $santri->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:#64748b;padding:2rem;">Belum ada data santri</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#santriTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            },
            pageLength: 25,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: 0 }, // Disable sorting on Checkbox column
                { orderable: false, targets: -1 } // Disable sorting on the Actions column
            ],
            order: [[1, 'asc']] // Initially order by Nama
        });

        // Handle Select All checkbox
        $('#selectAll').on('click', function(){
            var rows = table.rows({ 'search': 'applied' }).nodes();
            $('input[type="checkbox"].row-checkbox', rows).prop('checked', this.checked);
            updateBulkDeleteButton();
        });

        // Handle individual checkbox click
        $('#santriTable tbody').on('change', 'input[type="checkbox"].row-checkbox', function(){
            if(!this.checked){
                var el = $('#selectAll').get(0);
                if(el && el.checked && ('indeterminate' in el)){
                    el.indeterminate = true;
                }
            }
            updateBulkDeleteButton();
        });

        function updateBulkDeleteButton() {
            var selectedCount = $('.row-checkbox:checked').length;
            $('#selected-count').text(selectedCount);
            if(selectedCount > 0) {
                $('#btn-bulk-delete').show();
            } else {
                $('#btn-bulk-delete').hide();
            }
        }

        // Handle Bulk Delete Submit
        $('#btn-bulk-delete').on('click', function() {
            var selectedIds = [];
            $('.row-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length > 0) {
                if(confirm('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' data santri yang dipilih?')) {
                    $('#bulk-delete-ids').val(selectedIds.join(','));
                    $('#bulk-delete-form').submit();
                }
            }
        });
    });
</script>
@endsection
