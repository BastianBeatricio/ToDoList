@extends('master')

@section('konten_halaman')
<style>
    .grid-wrapper-kontak { display: flex; flex-wrap: wrap; }
    .equal-column { display: flex; flex-direction: column; height: 100%; }
    .box-form-pesan { height: 485px; }
    .box-list-pesan { height: 485px; display: flex; flex-direction: column; }
    .msg-scroll-area { flex: 1; overflow-y: auto; padding-right: 4px; }
    .style-placeholder::placeholder { color: #94a3b8 !important; opacity: 1 !important; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.3); border-radius: 8px; }
    ::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, 0.3); border-radius: 8px; }
</style>

<div class="row g-4 grid-wrapper-kontak">
    <div class="col-lg-4">
        <div class="equal-column">
            <div class="card glass-card p-4 box-form-pesan" style="background: rgba(30, 41, 59, 0.9); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 16px;">
                <h5 class="fw-700 text-info mb-4"><i class="fa-solid fa-envelope-open-text me-2"></i>Catat Pesan Masuk</h5>
                
                <form action="{{ route('kontak.store') }}" method="POST" class="d-flex flex-column justify-content-between h-100">
                    @csrf
                    <div class="mb-2">
                        <label class="text-white small fw-700 mb-1 d-block">PEMBERI PESAN / DOSEN <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Nama dosen atau pemberi instruksi..." required autocomplete="off" style="border-radius: 8px;">
                    </div>
                    
                    <div class="mb-2">
                        <label class="text-white small fw-700 mb-1 d-block">ISI PESAN / INSTRUKSI <span class="text-danger">*</span></label>
                        <textarea name="pesan" rows="4" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Tulis rincian pesan atau tugas yang disampaikan..." required style="border-radius: 8px; resize: none;"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="text-white small fw-700 mb-1 d-block">ASAL / LOKASI KETERANGAN</label>
                        <input type="text" name="keterangan" class="form-control bg-dark border-secondary py-2 text-white style-placeholder" placeholder="Contoh: Lab PLC, Bengkel CNC" autocomplete="off" style="border-radius: 8px;">
                    </div>
                    
                    <button type="submit" class="btn btn-info w-100 fw-bold py-2 text-dark" style="border-radius: 8px;">
                        <i class="fa-solid fa-paper-plane me-2"></i>BROADCAST PESAN
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="equal-column">
            <div class="card glass-card p-4 box-list-pesan" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px;">
                <h6 class="text-white fw-700 mb-4"><i class="fa-solid fa-clipboard-list text-info me-2"></i>Papan Log Pesan & Instruksi Aktif</h6>
                
                <div class="msg-scroll-area">
                    <div class="row g-3">
                        @forelse(($contacts ?? []) as $con)
                        <div class="col-12">
                            <div class="p-3 border-0 d-flex justify-content-between align-items-start rounded-4 shadow-sm" style="background: #1e293b; color: #f8fafc; border-left: 4px solid {{ $con->is_done ? '#10b981' : '#38bdf8' }} !important;">
                                <div class="d-flex gap-3 align-items-start">
                                    
                                    <form action="{{ route('kontak.update', $con->id) }}" method="POST" class="mt-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm p-0 border-0" style="background: transparent;">
                                            <i class="fa-regular {{ $con->is_done ? 'fa-square-check text-success fs-4' : 'fa-square text-secondary fs-4' }}"></i>
                                        </button>
                                    </form>
                                    
                                    <div>
                                        <h6 class="m-0 {{ $con->is_done ? 'text-decoration-line-through text-white-50' : 'text-white fw-800' }}"><i class="fa-solid fa-user-circle text-info me-2"></i>{{ $con->nama }}</h6>
                                        <p class="my-2 fs-6 {{ $con->is_done ? 'text-decoration-line-through text-muted' : 'text-white' }}" style="line-height: 1.5;">
                                            {{ $con->pesan }}
                                        </p>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <small class="text-white-50" style="font-size: 11px;">
                                                <i class="fa-regular fa-clock me-1 text-primary"></i> Diterima: {{ \Carbon\Carbon::parse($con->created_at)->format('d M Y (H:i)') }} WIB
                                            </small>
                                            @if($con->keterangan)
                                            <span class="badge bg-secondary text-white px-2 py-1" style="font-size: 10px; font-weight: 600;">{{ $con->keterangan }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <form action="{{ route('kontak.destroy', $con->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-white-50 p-0 border-0 ms-2" onclick="return confirm('Hapus pesan instruksi ini?')">
                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                    </button>
                                </form>
                                
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center small py-5 card my-auto" style="background: rgba(30, 41, 59, 0.3); border: 1px dashed #334155; color: #94a3b8 !important; border-radius: 12px;">
                            <i class="fa-regular fa-envelope mb-3 fs-3 text-info" style="opacity: 0.6;"></i>
                            <div class="fw-600 fs-6 text-white mb-1">Papan Pesan Bersih</div>
                            <div>Belum ada pesan atau instruksi praktikum masuk hari ini.</div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection