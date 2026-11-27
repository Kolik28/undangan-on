@extends('admin.layouts.app')

@section('title', 'Galeri & Slideshow Foto: '.$invitation->couple_name)
@section('page-title', 'Foto: '.$invitation->couple_name)

@section('topbar-actions')
    <a href="{{ route('admin.invitations.edit', $invitation) }}" class="btn btn-outline">← Kembali ke Detail</a>
@endsection

@push('styles')
<style>
    .photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:14px;margin-top:12px}
    .photo-item{border:1px solid var(--border);border-radius:6px;overflow:hidden;background:#fff}
    .photo-item img{width:100%;height:175px;object-fit:cover;display:block}
    .photo-meta{padding:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:12px}
    .preview-strip{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px}
    .preview-strip img{width:76px;height:76px;object-fit:cover;border-radius:4px;border:1px solid var(--border)}
</style>
@endpush

@section('content')
    @include('admin.invitations._subnav', ['invitation' => $invitation])

    <div class="card">
        <h2 class="card-title">Upload Foto Baru (Multi-Upload)</h2>
        <form method="POST" action="{{ route('admin.invitations.photos.store', $invitation) }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="type">Lokasi / Kategori Foto *</label>
                    <select id="type" name="type" required>
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="caption">Caption (Opsional)</label>
                    <input id="caption" type="text" name="caption" placeholder="Momen Prewedding">
                </div>
                <div class="field form-full">
                    <label for="photos">Pilih Satu atau Banyak Foto (Max 5MB per file) *</label>
                    <input id="photos" type="file" name="photos[]" accept="image/*" multiple required>
                    <div id="preview-strip" class="preview-strip"></div>
                </div>
            </div>
            <div style="margin-top:14px">
                <button type="submit" class="btn btn-gold">Upload Foto Sekarang</button>
            </div>
        </form>
    </div>

    @foreach ($types as $typeKey => $typeLabel)
        @php $items = $photosByType->get($typeKey, collect()); @endphp
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between">
                <h2 class="card-title" style="margin:0">{{ $typeLabel }}</h2>
                <span class="badge badge-amber">{{ $items->count() }} foto</span>
            </div>

            @if ($items->isEmpty())
                <p style="color:var(--muted);margin-top:10px;margin-bottom:0">Belum ada foto untuk kategori ini (template akan memakai foto bawaan jika kosong).</p>
            @else
                <div class="photo-grid">
                    @foreach ($items as $photo)
                        <div class="photo-item">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: $typeLabel }}">
                            <div class="photo-meta">
                                <span style="color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                    {{ $photo->caption ?: '#'.$photo->sort_order }}
                                </span>
                                <form method="POST" action="{{ route('admin.invitations.photos.destroy', [$invitation, $photo]) }}" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    document.getElementById('photos').addEventListener('change', function () {
        const strip = document.getElementById('preview-strip');
        strip.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            strip.appendChild(img);
        });
    });
</script>
@endpush
