@php $prefix = $isAdmin ? 'admin/' : ''; @endphp

<div class="card mt-4" id="komentar">
    <div class="card-header">
        <h5 class="mb-0">Chat</h5>
    </div>
    <div class="card-body">
        @forelse ($pengajuan->komentars as $k)
            <div class="d-flex mb-3">
                <div class="flex-grow-1 p-3 rounded {{ $k->user_id === $pengajuan->user_id ? 'bg-label-info' : 'bg-label-warning' }}">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $k->user->name }}
                            <span class="badge bg-label-secondary">{{ $k->user_id === $pengajuan->user_id ? 'Customer' : 'Admin' }}</span>
                        </strong>
                        <small class="text-muted">{{ $k->created_at->translatedFormat('d M Y H:i') }}</small>
                    </div>
                    <div class="mt-1">{{ $k->isi }}</div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada chat.</p>
        @endforelse

        <form action="{{ url($prefix . 'pengajuan/' . $pengajuan->id . '/komentar') }}" method="POST" class="mt-3">
            @csrf
            <div class="mb-2">
                <textarea name="isi" class="form-control" rows="2" placeholder="Tulis chat..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bx bx-send"></i> Kirim Chat
            </button>
        </form>
    </div>
</div>
