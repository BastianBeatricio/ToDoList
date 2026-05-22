@extends('master')

@section('konten_halaman')
<ul class="nav nav-tabs d-none" id="hiddenTabs">
    <li><button id="btn-dashboard" data-bs-toggle="tab" data-bs-target="#page-dashboard"></button></li>
    <li><button id="btn-todo" data-bs-toggle="tab" data-bs-target="#page-todo"></button></li>
    <li><button id="btn-kontak" data-bs-toggle="tab" data-bs-target="#page-kontak"></button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="page-dashboard">
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
            <h5 style="font-weight: 800; color: #4e73df; font-size: 14px; margin-bottom: 20px;"><i class="fa-solid fa-chart-line me-2"></i>SIAKAD Performance Analytics</h5>
            <div style="height: 250px;"><canvas id="mainLineChart"></canvas></div>
        </div>
        <div class="card border-0 shadow-sm p-5" style="border-radius: 12px; background: #ffffff;">
            <h4 style="font-weight: 800; color: #1e293b;">Selamat Datang di Portal SIAKAD</h4>
            <p class="text-muted mb-0" style="font-size: 13px; font-weight: 600;">Sistem terpadu untuk memonitor progres kegiatan akademik, aktivitas workshop CNC, dan proyek AI driving safety Anda secara *real-time*.</p>
        </div>
    </div>

    <div class="tab-pane fade" id="page-todo">
        <div class="row g-4 mb-4">
            <div class="col-md-3"><div class="card border-0 shadow-sm p-4" style="border-left: 5px solid #4e73df; border-radius: 12px;"><div style="font-size: 11px; font-weight: 800; color: #4e73df;">Total Agenda</div><div style="font-size: 24px; font-weight: 800;">{{ $totalTask }}</div></div></div>
            <div class="col-md-3"><div class="card border-0 shadow-sm p-4" style="border-left: 5px solid #f6c23e; border-radius: 12px;"><div style="font-size: 11px; font-weight: 800; color: #f6c23e;">Belum Selesai</div><div style="font-size: 24px; font-weight: 800;">{{ $activeTask }}</div></div></div>
            <div class="col-md-3"><div class="card border-0 shadow-sm p-4" style="border-left: 5px solid #1cc88a; border-radius: 12px;"><div style="font-size: 11px; font-weight: 800; color: #1cc88a;">Selesai (Success)</div><div style="font-size: 24px; font-weight: 800;">{{ $completedTask }}</div></div></div>
            <div class="col-md-3"><div class="card border-0 shadow-sm p-4" style="border-left: 5px solid #36b9cc; border-radius: 12px;"><div style="font-size: 11px; font-weight: 800; color: #36b9cc;">Total Progress</div><div style="font-size: 24px; font-weight: 800;">{{ $progressPercent }}%</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                    <h6 style="font-weight: 800; color: #4e73df; font-size: 12px; margin-bottom: 20px;"><i class="fa-solid fa-plus-circle me-2"></i>Tambah Tugas MySQL</h6>
                    <form action="{{ route('todo.store') }}" method="POST">
                        @csrf
                        <label style="font-size: 11px; font-weight: 800; color: #858796; margin-bottom: 6px;">NAMA KEGIATAN</label>
                        <input type="text" name="task_name" class="form-control mb-3" style="font-size: 13px; font-weight: 600;" placeholder="Contoh: Kalibrasi sensor..." required autocomplete="off">
                        
                        <div class="row mb-3">
                            <div class="col-7">
                                <label style="font-size: 11px; font-weight: 800; color: #858796; margin-bottom: 6px;">KATEGORI</label>
                                <select name="category" class="form-select" style="font-size: 13px; font-weight: 600;">
                                    <option value="academic">Academic</option>
                                    <option value="workshop">Workshop</option>
                                    <option value="ai_project">AI Project</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <label style="font-size: 11px; font-weight: 800; color: #858796; margin-bottom: 6px;">JAM MINUS</label>
                                <input type="number" name="jam_minus" class="form-control text-danger fw-bold" value="0" min="0" style="font-size: 13px;" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold" style="font-size: 13px; padding: 12px;">SIMPAN KE MYSQL</button>
                    </form>
                </div>
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 12px;">
                    <div style="height: 180px;"><canvas id="donutChart"></canvas></div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm p-4" style="min-height: 520px; border-radius: 12px;">
                    <ul class="nav nav-pills mb-4" role="tablist" style="background: #f8fafc; padding: 6px; border-radius: 10px;">
                        <li class="nav-item flex-fill"><button class="nav-link active w-100 fw-bold d-flex justify-content-between align-items-center" data-bs-toggle="pill" data-bs-target="#ac" type="button" style="font-size: 11px;">ACADEMIC <span class="badge bg-danger rounded-pill px-2">{{ $jamMinusAcademic }} Jam</span></button></li>
                        <li class="nav-item flex-fill mx-1"><button class="nav-link w-100 fw-bold d-flex justify-content-between align-items-center" data-bs-toggle="pill" data-bs-target="#ws" type="button" style="font-size: 11px;">WORKSHOP <span class="badge bg-danger rounded-pill px-2">{{ $jamMinusWorkshop }} Jam</span></button></li>
                        <li class="nav-item flex-fill"><button class="nav-link w-100 fw-bold d-flex justify-content-between align-items-center" data-bs-toggle="pill" data-bs-target="#ai" type="button" style="font-size: 11px;">AI PROJECT <span class="badge bg-danger rounded-pill px-2">{{ $jamMinusAI }} Jam</span></button></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="ac">@include('todo_list_renderer', ['filtered' => $todos->where('category', 'academic')])</div>
                        <div class="tab-pane fade" id="ws">@include('todo_list_renderer', ['filtered' => $todos->where('category', 'workshop')])</div>
                        <div class="tab-pane fade" id="ai">@include('todo_list_renderer', ['filtered' => $todos->where('category', 'ai_project')])</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="page-kontak">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
            <h5 style="font-weight: 800; color: #4e73df; font-size: 14px; margin-bottom: 25px;"><i class="fa-solid fa-address-book me-2"></i>Direktori Instruktur ATMI</h5>
            <div class="row g-4">
                <div class="col-md-6"><div class="p-3 rounded shadow-sm border-start border-4" style="background: #f8fafc; border-left-color: #4e73df !important;"><div style="font-weight: 800; font-size: 14px;">Bpk. Yohanes Triyono, M.T.</div><div style="font-size: 12px; color: #858796;">Dosen Pembimbing Akademik</div></div></div>
                <div class="col-md-6"><div class="p-3 rounded shadow-sm border-start border-4" style="background: #f8fafc; border-left-color: #f6c23e !important;"><div style="font-weight: 800; font-size: 14px;">Bpk. Ign. Sukamto</div><div style="font-size: 12px; color: #858796;">Instruktur Utama Workshop CNC</div></div></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Chart(document.getElementById('mainLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], datasets: [{ data: [3.42, 3.55, 3.68, 3.62, 3.75, 3.82], borderColor: '#4e73df', backgroundColor: 'rgba(78, 115, 223, 0.05)', tension: 0.3, fill: true }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
        
        new Chart(document.getElementById('donutChart').getContext('2d'), {
            type: 'doughnut',
            data: { labels: ['Academic', 'Workshop', 'AI Project'], datasets: [{ data: [{{$academicCount}}, {{$workshopCount}}, {{$aiCount}}], backgroundColor: ['#4e73df', '#f6c23e', '#1cc88a'], borderWidth: 2 }] },
            options: { maintainAspectRatio: false, cutout: '73%', plugins: { legend: { position: 'bottom', labels: { font: { size: 10, weight: '700' } } } } }
        });
    });
</script>
@endsection