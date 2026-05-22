<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD ATMI Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background: #0f172a; color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .sidebar { background: #1e293b; height: 100vh; width: 260px; position: fixed; top: 0; left: 0; border-right: 1px solid #334155; z-index: 100; }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .nav-link { color: #94a3b8; font-weight: 600; padding: 14px 24px; border-radius: 12px; margin: 4px 16px; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { color: #38bdf8; background: rgba(56, 189, 248, 0.1); }
        .glass-card { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; }
        .clock-box { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); font-weight: 700; letter-spacing: 1px; border-radius: 12px; box-shadow: 0 4px 14px rgba(3, 105, 161, 0.4); }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column pt-4">
        <div class="px-4 mb-5">
            <h4 class="fw-800 text-white m-0"><i class="fa-solid fa-circle-nodes text-info me-2"></i>SIAKAD HUB</h4>
            <small class="text-info fw-600">POLITEKNIK ATMI</small>
        </div>
        <div class="nav flex-column m-0">
            <a href="{{ url('/utama') }}" class="nav-link {{ Request::is('utama') ? 'active' : '' }}"><i class="fa-solid fa-chart-pie me-3"></i>Dashboard</a>
            <a href="{{ url('/tugas') }}" class="nav-link {{ Request::is('tugas') ? 'active' : '' }}"><i class="fa-solid fa-list-check me-3"></i>To Do App</a>
            <a href="{{ url('/jam-kerja') }}" class="nav-link {{ Request::is('jam-kerja') ? 'active' : '' }}"><i class="fa-solid fa-business-time me-3"></i>Neraca Jam</a>
            <a href="{{ url('/kontak') }}" class="nav-link {{ Request::is('kontak') ? 'active' : '' }}"><i class="fa-solid fa-address-book me-3"></i>Manajemen Kontak</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-700 text-white mb-1">Bastian Beatricio</h2>
                <span class="text-white-50 small fw-700" style="letter-spacing: 1px;">NIM: 2026–ATMI–04</span>
            </div>
            <div class="clock-box px-4 py-2 text-white text-center">
                <i class="fa-regular fa-clock me-2"></i><span id="liveClock">00:00:00</span> WIB
            </div>
        </div>
        @yield('konten_halaman')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            document.getElementById('liveClock').innerText = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    @yield('scripts')
</body>
</html>