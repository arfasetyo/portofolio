@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Skill — Control Panel')
@section('header', $isEdit ? 'Edit Skill' : 'Tambah Skill Baru')

@section('content')
    <div class="bg-white border border-cream-deep shadow-sm rounded-2xl p-6 sm:p-8 max-w-2xl">
        <form action="{{ $isEdit ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-medium text-forest mb-1.5">Kategori *</label>
                    <select id="kategori" name="kategori" class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-forest text-sm focus:outline-none focus:border-sage-dark">
                        <option value="spesialisasi" @selected(old('kategori', $skill->kategori) === 'spesialisasi')>Spesialisasi (Court &amp; Code)</option>
                        <option value="metodologi" @selected(old('kategori', $skill->kategori) === 'metodologi')>Metodologi (4-Quarter Game Plan)</option>
                    </select>
                </div>
                <div>
                    <label for="level" class="block text-xs font-medium text-forest mb-1.5">Rating (0 - 100) *</label>
                    <input type="number" id="level" name="level" value="{{ old('level', $skill->level) }}" min="0" max="100" required
                        class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-forest text-sm focus:outline-none focus:border-sage-dark" />
                </div>
            </div>

            <div>
                <label for="judul" class="block text-xs font-medium text-forest mb-1.5">Judul Skill *</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $skill->judul) }}" required
                    class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-forest text-sm focus:outline-none focus:border-sage-dark" />
            </div>

            <div>
                <label for="detail" class="block text-xs font-medium text-forest mb-1.5">Detail / Keterangan *</label>
                <textarea id="detail" name="detail" rows="3" required
                    class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-forest text-sm focus:outline-none focus:border-sage-dark">{{ old('detail', $skill->detail) }}</textarea>
            </div>

            <div>
                <label for="urutan" class="block text-xs font-medium text-forest mb-1.5">Urutan</label>
                <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $skill->urutan) }}" min="0"
                    class="w-full px-4 py-2.5 bg-paper border border-cream-deep rounded-lg text-forest text-sm focus:outline-none focus:border-sage-dark" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-lg font-bold text-sm text-white bg-forest hover:bg-forest-hover text-white transition-all shadow-sm cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Skill' }}
                </button>
                <a href="{{ route('admin.skills.index') }}" class="px-6 py-2.5 rounded-lg font-semibold text-sm text-forest bg-paper border border-cream-deep hover:border-white/30">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
