@extends('master')
@section('konten_halaman')
<style>
    /* Mengunci layout utama agar panel kiri dan kanan sejajar sempurna tanpa celah kosong (Simetris) */
    .grid-wrapper-tugas {
        display: flex;
        flex-wrap: wrap;
    }
    .flex-column-equal {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    /* Mengunci tinggi box atas dan bawah secara presisi agar tidak melompat-lompat */
    .box-agenda-tugas {
        height: 380px;
        display: flex;
        flex-direction: column;
    }
    .scrollable-todo-area {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
    }
    .box-analytics-mini {
        height: 195px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    /* Desain angka statistik besar yang profesional */
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 5px;
    }
    /* Injeksi style khusus agar teks placeholder terlihat jelas di semua browser */
    .style-placeholder::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
    }
    .style-placeholder:-ms-input-placeholder {
        color: #94a3b8 !important;
    }
    .style-placeholder::-ms-input-placeholder {
        color: #94a3b8 !important;
    }
    /* Scrollbar halus bertema gelap */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.3); border-radius: 8px; }
    ::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, 0.3); border-radius: 8px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(56, 189, 248, 0.5); }
</style>

<div class="row g-4 grid-wrapper-tugas">
    <div class="col-lg-4">
        <div class="flex-column-equal">
            <div class="card glass-card p-4 mb-4" style="background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(56, 189, 248, 0.15); border-radius: 16px; height: 380px;">
                <h5 class="fw-700 text-info mb-4"><i class="fa-solid fa-circle-plus me-2"></i>Tambah Agenda</h5>
                
                <form action="{{ route('todo.store') }}" method="POST" class="d-flex flex-column justify-content-between h-100">
                    @csrf
                    <div class="mb-2">
                        <label class="text-white small fw-700 mb-1 d-block" style="letter-spacing: 0.5px;">NAMA AGENDA</label>
                        <input type="text" name="task_name" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Masukkan nama tugas atau agenda baru..." required autocomplete="off" style="border-radius: 8px; color: #f8fafc !important;">
                    </div>
                    
                    <div class="mb-2">
                        <label class="text-white small fw-700 mb-1 d-block" style="letter-spacing: 0.5px;">TENGGAT WAKTU (DUE DATE) <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control bg-dark text-white border-secondary py-2" required style="border-radius: 8px;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-white small fw-700 mb-1 d-block" style="letter-spacing: 0.5px;">KELOMPOK KATEGORI</label>
                        <select name="category" class="form-select bg-dark text-white border-secondary py-2" style="border-radius: 8px;">
                            <option value="academic">Academic</option>
                            <option value="workshop">Workshop</option>
                            <option value="ai_project">AI Project</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-info w-100 fw-bold py-2 text-dark" style="border-radius: 8px; box-shadow: 0 4px 12px rgba(56, 189, 248, 0.2);">
                        <i class="fa-solid fa-floppy-disk me-2"></i>SIMPAN AGENDA
                    </button>
                </form>
            </div>

            <div class="card glass-card p-4 text-center box-analytics-mini" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.03); border-radius: 16px;">
                <h6 class="text-white-50 small fw-700 mb-2" style="letter-spacing: 0.5px;">DISTRIBUSI JENIS TUGAS</h6>
                <div style="height: 130px; width: 100%; position: relative;"><canvas id="todoPolarChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="flex-column-equal">
            <div class="card glass-card p-4 mb-4 box-agenda-tugas" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px;">
                <ul class="nav nav-pills mb-4 nav-justified" role="tablist" style="background: #0f172a; padding: 6px; border-radius: 12px; border: 1px solid #334155;">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold text-uppercase py-2.5" data-bs-toggle="pill" data-bs-target="#tabAcademic" type="button" style="border-radius: 8px;">
                            <i class="fa-solid fa-graduation-cap me-2 text-primary"></i>Academic ({{ $academicCount ?? 0 }})
                        </button>
                    </li>
                    <li class="nav-item mx-1">
                        <button class="nav-link fw-bold text-uppercase py-2.5" data-bs-toggle="pill" data-bs-target="#tabWorkshop" type="button" style="border-radius: 8px;">
                            <i class="fa-solid fa-screwdriver-wrench me-2 text-warning"></i>Workshop ({{ $workshopCount ?? 0 }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold text-uppercase py-2.5" data-bs-toggle="pill" data-bs-target="#tabAI" type="button" style="border-radius: 8px;">
                            <i class="fa-solid fa-microchip me-2 text-success"></i>AI Project ({{ $aiCount ?? 0 }})
                        </button>
                    </li>
                </ul>

                <div class="scrollable-todo-area">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabAcademic">
                            @include('todo_list_renderer', ['filtered' => $todos->where('category', 'academic')])
                        </div>
                        <div class="tab-pane fade" id="tabWorkshop">
                            @include('todo_list_renderer', ['filtered' => $todos->where('category', 'workshop')])
                        </div>
                        <div class="tab-pane fade" id="tabAI">
                            @include('todo_list_renderer', ['filtered' => $todos->where('category', 'ai_project')])
                        </div>
                    </div>
                </div>
            </div>

            <div class="card glass-card p-4 box-analytics-mini" style="background: rgba(30, 41, 59, 0.4); border-radius: 16px; border-left: 1px solid rgba(255,255,255,0.05); border-right: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05); border-top: 4px solid #38bdf8;">
                <h6 class="text-white fw-700 mb-3"><i class="fa-solid fa-chart-line text-info me-2"></i>Statistik & Kinerja Agenda Aktif</h6>
                
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 rounded-3" style="background: rgba(15, 23, 42, 0.5); border: 1px solid #334155;">
                            <div class="stat-number text-white">{{ $totalTask ?? 0 }}</div>
                            <small class="text-white-50 fw-600" style="font-size: 11px;">TOTAL AGENDA</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);">
                            <div class="stat-number text-success">{{ $completedTask ?? 0 }}</div>
                            <small class="text-success fw-600" style="font-size: 11px;">AGENDA SELESAI</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);">
                            <div class="stat-number text-danger">{{ $activeTask ?? 0 }}</div>
                            <small class="text-danger fw-600" style="font-size: 11px;">BELUM SELESAI</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Chart(document.getElementById('todoPolarChart').getContext('2d'), {
            type: 'polarArea',
            data: {
                labels: ['Academic', 'Workshop', 'AI Project'],
                datasets: [{
                    data: [{{ $academicCount ?? 0 }}, {{ $workshopCount ?? 0 }}, {{ $aiCount ?? 0 }}],
                    backgroundColor: ['rgba(56, 189, 248, 0.6)', 'rgba(251, 191, 36, 0.6)', 'rgba(34, 197, 94, 0.6)'],
                    borderColor: '#1e293b', borderWidth: 2
                }]
            },
            options: { 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } }, 
                scales: { r: { grid: { color: '#334155' }, angleLines: { color: '#334155' }, ticks: { display: false } } } 
            }
        });
    });
</script>
@endsection