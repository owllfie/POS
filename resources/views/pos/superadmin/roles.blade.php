@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Role Rules</h1>
        <p class="text-xs text-brand-500">Configure access control levels and module permission allocations per system role.</p>
    </div>

    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider text-brand-950">Module Permissions Check Matrix</h3>

        <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                        <th class="p-3">Module Name</th>
                        @foreach($roles as $rl)
                            <th class="p-3 text-center uppercase">{{ $rl->role }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Group permissions by module to build matrix row-wise
                        $modules = [
                            'Order Queue', 'Proses Transaksi', 'Cetak Struk', 'Laporan Harian', 'Laporan Mingguan',
                            'Laporan Bulanan', 'Laporan Transaksi', 'Manage Kategori', 'Manage Menu', 'Manage Meja',
                            'Manage Shift', 'Manage Users', 'Manage Pesanan', 'Manage Role & Akses', 'Activity Log',
                            'Web Settings', 'Backup Database'
                        ];
                    @endphp

                    @foreach($modules as $mod)
                        <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                            <td class="p-3 font-bold text-brand-800 dark:text-brand-105">{{ $mod }}</td>
                            @foreach($roles as $rl)
                                @php
                                    $p = $permissions->where('id_role', $rl->id_role)->where('modul', $mod)->first();
                                @endphp
                                <td class="p-3 text-center">
                                    @if($p)
                                        <input type="checkbox" 
                                            class="permission-checkbox h-4 w-4 rounded border-brand-350 text-accent-500 focus:ring-accent-400"
                                            data-id="{{ $p->id_akses }}" 
                                            {{ $p->allowed === '1' ? 'checked' : '' }}
                                            {{ $rl->id_role == 1 ? 'disabled' : '' }}> <!-- superadmin rules locked -->
                                    @else
                                        <span class="text-brand-350">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.permission-checkbox').forEach(chk => {
        chk.addEventListener('change', function() {
            const idAkses = this.getAttribute('data-id');
            const allowed = this.checked ? '1' : '0';

            fetch('/superadmin/roles/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id_akses: idAkses,
                    allowed: allowed
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log('Permission updated successfully.');
                } else {
                    alert('Failed to update permission.');
                    this.checked = !this.checked; // reverse UI
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error.');
                this.checked = !this.checked; // reverse UI
            });
        });
    });
</script>
@endpush
