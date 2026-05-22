@extends('master')
@section('konten_halaman')
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card glass-card p-4 h-100">
            <h6 class="text-muted fw-600 small mb-3"><i class="fa-solid fa-bars-progress text-primary me-2"></i>PROGRESS AGENDA TUGAS</h6>
            <div class="d-flex align-items-baseline gap-2 mb-2">
                <h1 class="fw-800 m-0 text-white">{{ $progressPercent ?? 0 }}%</h1>
                <span class="text-muted small">Selesai</span>
            </div>
            <div class="progress bg-secondary" style="height: 10px; border-radius: 10px;">
                <div class="progress-bar bg-info progress-bar-striped progress-bar-animated" style="width: {{ $progressPercent ?? 0 }}%"></div>
            </div>
            <div class="d-flex justify-content-between mt-3 text-muted small">
                <span>Total: {{ $totalTask ?? 0 }}</span>
                <span>Aktif: {{ $activeTask ?? 0 }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card glass-card p-4 h-100" style="border-left: 5px solid {{ ($saldoJam ?? 0) >= 0 ? '#10b981' : '#ef4444' }};">
            <h6 class="text-muted fw-600 small mb-3"><i class="fa-solid fa-scale-unbalanced text-warning me-2"></i>NERACA JAM PRAKTIK</h6>
            <div class="p-3 rounded text-center" style="background: rgba(255,255,255,0.03);">
                <div class="small text-muted mb-1">SALDO BERSIH AKTIF</div>
                <h2 class="fw-800 m-0 {{ ($saldoJam ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ ($saldoJam ?? 0) > 0 ? '+' : '' }}{{ $saldoJam ?? 0 }} Jam
                </h2>
                <span class="badge {{ ($saldoJam ?? 0) >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} mt-2 px-3 py-1">
                    {{ ($saldoJam ?? 0) >= 0 ? 'Posisi Aman (Surplus)' : 'Peringatan: Defisit Hutang Jam!' }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="card glass-card p-4">
    <h6 class="text-white fw-700 mb-4"><i class="fa-solid fa-chart-simple text-info me-2"></i>Analisis Komparasi Dashboard</h6>
    <div class="row align-items-center">
        <div class="col-md-6 mb-3 mb-md-0"><div style="height: 240px;"><canvas id="dashDonut"></canvas></div></div>
        <div class="col-md-6"><div style="height: 240px;"><canvas id="dashBar"></canvas></div></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Chart(document.getElementById('dashDonut').getContext('2d'), {
            type: 'doughnut',
            data: { labels: ['Selesai', 'Belum Selesai'], datasets: [{ data: [{{ $completedTask ?? 0 }}, {{ $activeTask ?? 0 }}], backgroundColor: ['#06b6d4', '#64748b'], borderWidth: 0 }] },
            options: { maintainAspectRatio: false, cutout: '75%', plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8' } } } }
        });

        new Chart(document.getElementById('dashBar').getContext('2d'), {
            type: 'bar',
            data: { labels: ['Jam Plus (+)', 'Jam Minus (-)'], datasets: [{ label: 'Total Jam', data: [{{ $totalPlus ?? 0 }}, {{ $totalMinus ?? 0 }}], backgroundColor: ['#10b981', '#ef4444'], borderRadius: 6 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: '#334155' }, ticks: { color: '#94a3b8' } }, x: { ticks: { color: '#94a3b8' } } } }
        });
    });
</script>
@endsection