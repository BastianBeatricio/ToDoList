@extends('master')
@section('konten_halaman')
<style>
    .grid-wrapper-jam {
        display: flex;
        flex-wrap: wrap;
    }
    /* Kunci tinggi box pembungkus luar agar kokoh dan tidak membesar melar */
    .box-log-jam {
        height: 530px; 
        display: flex;
        flex-direction: column;
        background: rgba(30, 41, 59, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
    }
    /* Kunci tinggi area list data & aktifkan scroll internal */
    .scrollable-log-area {
        height: 240px;
        max-height: 240px;
        overflow-y: auto;
        padding-right: 4px;
        margin-top: 5px;
    }
    .style-placeholder::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
    }
    /* Susunan baris data riwayat jam kerja */
    .row-log-item {
        background: #1e293b; 
        color: #f8fafc;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    /* Kustomisasi scrollbar halus */
    .scrollable-log-area::-webkit-scrollbar { width: 5px; }
    .scrollable-log-area::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.2); border-radius: 8px; }
    .scrollable-log-area::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, 0.3); border-radius: 8px; }
</style>

<div class="card border-0 p-4 mb-4 text-center text-white shadow-sm" style="border-radius: 16px; background: {{ ($saldoJam ?? 0) >= 0 ? 'linear-gradient(135deg, #10b981 0%, #059669 100%)' : 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)' }};">
    <div class="small fw-600 opacity-75 text-uppercase tracking-wider" style="letter-spacing: 1px;">Kompensasi Jam Praktik Bersih</div>
    <h1 class="fw-900 my-2 display-4" style="letter-spacing: -1px;">{{ ($saldoJam ?? 0) > 0 ? '+' : '' }}{{ $saldoJam ?? 0 }} Jam</h1>
    <p class="m-0 small opacity-90 fw-600">
        <i class="fa-solid {{ ($saldoJam ?? 0) >= 0 ? 'fa-circle-check' : 'fa-triangle-exclamation' }} me-2"></i>
        {{ ($saldoJam ?? 0) >= 0 ? 'Kondisi Aman! Jam kerja Anda surplus/seimbang.' : 'Perhatian! Anda memiliki sisa tanggungan jam praktik.' }}
    </p>
</div>

<div class="row g-4 grid-wrapper-jam mb-4">
    <div class="col-md-6">
        <div class="card p-4 h-100 box-log-jam">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="text-danger fw-700 m-0"><i class="fa-solid fa-circle-minus me-2"></i>LOG JAM MINUS</h6>
                <span class="badge bg-danger fs-6 px-3" style="border-radius: 6px;">{{ $totalMinus ?? 0 }} Jam</span>
            </div>
            
            <form action="{{ route('jam.minus') }}" method="POST" class="mb-3 pb-3 border-bottom border-secondary">
                @csrf
                <div class="mb-3">
                    <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">ALASAN PELANGGARAN / MINUS</label>
                    <input type="text" name="keterangan" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Contoh: Terlambat workshop, Alpa..." required autocomplete="off" style="border-radius: 8px;">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">TANGGAL KEJADIAN</label>
                        <input type="date" name="tanggal" class="form-control bg-dark text-white border-secondary py-2" required style="border-radius: 8px;">
                    </div>
                    <div class="col-3">
                        <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">BOBOT</label>
                        <input type="number" name="jumlah_jam" class="form-control bg-dark border-secondary py-2 text-white text-center style-placeholder" placeholder="Jam" required min="1" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" style="border-radius: 8px;">
                    </div>
                    <div class="col-3 d-flex align-items-flex-end">
                        <button type="submit" class="btn btn-danger fw-bold w-100 mt-auto" style="border-radius: 8px; height: calc(2.25rem + 2px);">INPUT</button>
                    </div>
                </div>
            </form>

            <div class="scrollable-log-area">
                @forelse(($dataMinus ?? []) as $jm)
                <div class="row-log-item border-start border-danger border-3" style="border-color: #ef4444 !important;">
                    <div class="d-flex flex-column gap-1">
                        <div class="fw-700 text-white fs-6">{{ $jm->keterangan }}</div>
                        <div class="d-flex align-items-center gap-3 mt-1">
                            <small class="text-white-50" style="font-size: 11px;">
                                <i class="fa-regular fa-calendar me-2 text-danger"></i>{{ $jm->tanggal ? \Carbon\Carbon::parse($jm->tanggal)->format('d M Y') : '-' }}
                            </small>
                            <span class="text-danger small fw-800" style="font-size: 11px; background: rgba(239, 68, 68, 0.15); padding: 1px 8px; border-radius: 4px;">{{ $jm->jumlah_jam }} Jam</span>
                        </div>
                    </div>
                    <form action="{{ route('jam.minus.destroy', $jm->id) }}" method="POST" class="m-0 p-0">
                        @csrf @method('DELETE') 
                        <button type="submit" class="btn btn-link text-white-50 p-2 border-0 m-0"><i class="fa-solid fa-trash-can text-danger fs-6"></i></button>
                    </form>
                </div>
                @empty
                <div class="text-center text-white-50 small py-5 my-auto">
                    <i class="fa-solid fa-circle-minus mb-2 fs-4 text-secondary" style="opacity: 0.4;"></i>
                    <div>Belum ada riwayat rekaman jam minus.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100 box-log-jam">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="text-success fw-700 m-0"><i class="fa-solid fa-circle-plus me-2"></i>LOG JAM PLUS</h6>
                <span class="badge bg-success fs-6 px-3" style="border-radius: 6px;">+{{ $totalPlus ?? 0 }} Jam</span>
            </div>
            
            <form action="{{ route('jam.plus') }}" method="POST" class="mb-3 pb-3 border-bottom border-secondary">
                @csrf
                <div class="mb-3">
                    <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">KETERANGAN LEMBUR / PRESTASI</label>
                    <input type="text" name="keterangan" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Contoh: Lembur kompensasi, Projek inovasi..." required autocomplete="off" style="border-radius: 8px;">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">TANGGAL KEJADIAN</label>
                        <input type="date" name="tanggal" class="form-control bg-dark text-white border-secondary py-2" required style="border-radius: 8px;">
                    </div>
                    <div class="col-3">
                        <label class="text-white small fw-700 mb-1.5 d-block" style="letter-spacing: 0.5px;">BOBOT</label>
                        <input type="number" name="jumlah_jam" class="form-control bg-dark border-secondary py-2 text-white text-center style-placeholder" placeholder="Jam" required min="1" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" style="border-radius: 8px;">
                    </div>
                    <div class="col-3 d-flex align-items-flex-end">
                        <button type="submit" class="btn btn-success fw-bold w-100 mt-auto" style="border-radius: 8px; height: calc(2.25rem + 2px);">INPUT</button>
                    </div>
                </div>
            </form>

            <div class="scrollable-log-area">
                @forelse(($dataPlus ?? []) as $jp)
                <div class="row-log-item border-start border-success border-3" style="border-color: #10b981 !important;">
                    <div class="d-flex flex-column gap-1">
                        <div class="fw-700 text-white fs-6">{{ $jp->keterangan }}</div>
                        <div class="d-flex align-items-center gap-3 mt-1">
                            <small class="text-white-50" style="font-size: 11px;">
                                <i class="fa-regular fa-calendar me-2 text-success"></i>{{ $jp->tanggal ? \Carbon\Carbon::parse($jp->tanggal)->format('d M Y') : '-' }}
                            </small>
                            <span class="text-success small fw-800" style="font-size: 11px; background: rgba(16, 185, 129, 0.15); padding: 1px 8px; border-radius: 4px;">+{{ $jp->jumlah_jam }} Jam</span>
                        </div>
                    </div>
                    <form action="{{ route('jam.plus.destroy', $jp->id) }}" method="POST" class="m-0 p-0">
                        @csrf @method('DELETE') 
                        <button type="submit" class="btn btn-link text-white-50 p-2 border-0 m-0"><i class="fa-solid fa-trash-can text-danger fs-6"></i></button>
                    </form>
                </div>
                @empty
                <div class="text-center text-white-50 small py-5 my-auto">
                    <i class="fa-solid fa-circle-plus mb-2 fs-4 text-secondary" style="opacity: 0.4;"></i>
                    <div>Belum ada riwayat rekaman jam plus.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card glass-card p-4" style="background: rgba(30, 41, 59, 0.5); border-radius: 16px; border: 1px solid rgba(255,255,255,0.05);">
    <h6 class="text-white fw-700 text-center mb-4"><i class="fa-solid fa-chart-column text-info me-2"></i>Grafik Kompensasi Neraca Saldo Jam Kerja</h6>
    <div style="height: 250px; width:100%; position: relative;"><canvas id="neracaJamChart"></canvas></div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const totalPlus = {{ $totalPlus ?? 0 }};
        const totalMinus = {{ $totalMinus ?? 0 }};
        const saldoVal = {{ $saldoJam ?? 0 }};
        
        const dynamicColor = saldoVal >= 0 ? '#10b981' : '#ef4444';
        
        new Chart(document.getElementById('neracaJamChart').getContext('2d'), {
            type: 'bar',
            data: { 
                labels: ['Total Jam Plus (+)', 'Total Jam Minus (-)', 'SALDO BERSIH AKHIR'], 
                datasets: [{ 
                    data: [totalPlus, totalMinus, saldoVal], 
                    backgroundColor: ['#10b981', '#ef4444', dynamicColor], 
                    borderRadius: 8,
                    maxBarThickness: 50
                }] 
            },
            options: { 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } }, 
                scales: { 
                    y: { 
                        grid: { color: 'rgba(255, 255, 255, 0.08)' }, 
                        ticks: { color: '#94a3b8' } 
                    }, 
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#94a3b8' } 
                    } 
                } 
            }
        });
    });
</script>
@endsection