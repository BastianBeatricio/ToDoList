<div class="list-group mt-2">
    @forelse(($filtered ?? []) as $item)
    <div class="list-group-item border-0 d-flex justify-content-between align-items-center mb-3 rounded-4 p-3 shadow-sm" style="background: #1e293b; color:#f8fafc;">
        <div class="d-flex align-items-center gap-3">
            <form action="{{ route('todo.update', $item->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm p-0 border-0">
                    <i class="fa-regular {{ $item->is_completed ? 'fa-circle-check text-info fs-5' : 'fa-circle text-secondary fs-5' }}"></i>
                </button>
            </form>
            
            <div>
                <span class="{{ $item->is_completed ? 'text-decoration-line-through text-white-50' : 'fw-600 text-white' }} d-block fs-6" style="letter-spacing: 0.3px;">
                    {{ $item->task_name }}
                </span>
                <div class="mt-1 d-flex gap-2 flex-wrap align-items-center">
                    <small class="text-white-50 me-2" style="font-size: 11px;">
                        <i class="fa-solid fa-file-pen me-1 text-primary"></i> Input: {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                    </small>
                    
                    @if($item->due_date)
                    <small class="text-info fw-700" style="font-size: 11px; background: rgba(56, 189, 248, 0.15); padding: 3px 10px; border-radius: 6px; border: 1px solid rgba(56, 189, 248, 0.2); letter-spacing: 0.3px;">
                        <i class="fa-regular fa-calendar-clock me-1"></i> Deadline: {{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}
                    </small>
                    @endif
                </div>
            </div>
        </div>
        
        <form action="{{ route('todo.destroy', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-link text-white-50 p-0 m-0 border-0"><i class="fa-solid fa-trash-can text-danger"></i></button>
        </form>
    </div>
    @empty
    <div class="text-center text-muted small py-5 card glass-card" style="background: rgba(30, 41, 59, 0.3); border: 1px dashed #334155;">
        <i class="fa-regular fa-folder-open mb-2 fs-4 text-secondary"></i>
        <div>Belum ada daftar agenda di kategori ini.</div>
    </div>
    @endforelse
</div>