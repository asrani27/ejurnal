@extends('layouts.master')

@section('title', 'Edit Naskah')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Edit Naskah</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Perbarui informasi naskah Anda.</div>
        </div>
        <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="flex items-center gap-2 text-slate-600 hover:text-slate-800 no-underline text-[13px] font-medium transition-colors">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('author.manuscripts.update', $manuscript->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Main Info Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Informasi Naskah</div>
                    <div class="text-[11px] text-slate-500">Judul, abstrak, dan kategori naskah</div>
                </div>
            </div>

            <div class="space-y-5">
                <!-- Manuscript Number (Read Only) -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-700 mb-1.5">No. Naskah</label>
                    <input type="text" value="{{ $manuscript->manuscript_no }}" readonly
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] bg-slate-50 text-slate-500">
                </div>

                <!-- Title -->
                <div>
                    <label for="title" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                        Judul Naskah <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $manuscript->title) }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                        placeholder="Masukkan judul naskah Anda">
                    @error('title')
                        <p class="mt-1.5 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Abstract -->
                <div>
                    <label for="abstract" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                        Abstrak <span class="text-red-500">*</span>
                    </label>
                    <textarea id="abstract" name="abstract" rows="5" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none @error('abstract') border-red-500 @enderror"
                        placeholder="Tuliskan abstrak naskah Anda di sini...">{{ old('abstract', $manuscript->abstract) }}</textarea>
                    <p class="mt-1.5 text-[10px] text-slate-500">Minimal 100 karakter. Abstrak harus jelas dan mencakup tujuan, metode, dan hasil penelitian.</p>
                    @error('abstract')
                        <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category & Review Type -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="category_id" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $manuscript->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1.5 text-[11px] text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="review_type" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                            Tipe Review <span class="text-red-500">*</span>
                        </label>
                        <select id="review_type" name="review_type" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('review_type') border-red-500 @enderror">
                            <option value="">Pilih Tipe Review</option>
                            <option value="single_blind" {{ old('review_type', $manuscript->review_type) == 'single_blind' ? 'selected' : '' }}>
                                Single Blind Review
                            </option>
                            <option value="double_blind" {{ old('review_type', $manuscript->review_type) == 'double_blind' ? 'selected' : '' }}>
                                Double Blind Review
                            </option>
                        </select>
                        @error('review_type')
                            <p class="mt-1.5 text-[11px] text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Open Access -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="open_access" name="open_access" value="1" {{ old('open_access', $manuscript->open_access) ? 'checked' : '' }}
                        class="w-[18px] h-[18px] rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                    <label for="open_access" class="text-[12px] font-medium text-slate-700 cursor-pointer">
                        Jadikan naskah ini sebagai Open Access
                    </label>
                </div>
            </div>
        </div>

        <!-- Manuscript File Upload Card -->
        @if($manuscript->status === 'revision_required')
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="12" y1="18" x2="12" y2="12" />
                        <line x1="9" y1="15" x2="15" y2="15" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Upload Naskah Revisi</div>
                    <div class="text-[11px] text-slate-500">Unggah file naskah revisi dalam format PDF</div>
                </div>
            </div>

            <!-- Existing Files -->
            @if($manuscript->manuscriptFiles->where('file_type', 'manuscript')->count() > 0)
                <div class="mb-5 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-3">File Naskah Tersimpan</div>
                    <div class="space-y-2">
                        @foreach($manuscript->manuscriptFiles->where('file_type', 'manuscript') as $file)
                            <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                                        <svg width="18" height="18" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[12px] font-medium text-slate-700">{{ $file->original_name }}</div>
                                        <div class="text-[10px] text-slate-500">Versi {{ $file->version }} • {{ number_format($file->file_size / 1024, 1) }} KB</div>
                                    </div>
                                </div>
                                <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-[11px] font-medium">
                                    Unduh
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="manuscript_file" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                    Upload Naskah Revisi Baru
                </label>
                <input type="file" id="manuscript_file" name="manuscript_file" accept=".pdf"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('manuscript_file') border-red-500 @enderror">
                <p class="mt-1.5 text-[10px] text-slate-500">Format: PDF. Maksimal ukuran: 2 MB. File baru akan disimpan sebagai versi revisi.</p>
                @error('manuscript_file')
                    <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>
        @else
        <!-- Draft Upload Section - Replace existing file -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="12" y1="18" x2="12" y2="12" />
                        <line x1="9" y1="15" x2="15" y2="15" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Upload Naskah</div>
                    <div class="text-[11px] text-slate-500">Unggah file naskah dalam format PDF</div>
                </div>
            </div>

            <!-- Existing Files -->
            @if($manuscript->manuscriptFiles->where('file_type', 'manuscript')->count() > 0)
                <div class="mb-5 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-3">File Naskah Tersimpan</div>
                    <div class="space-y-2">
                        @foreach($manuscript->manuscriptFiles->where('file_type', 'manuscript') as $file)
                            <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                                        <svg width="18" height="18" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[12px] font-medium text-slate-700">{{ $file->original_name }}</div>
                                        <div class="text-[10px] text-slate-500">Versi {{ $file->version }} • {{ number_format($file->file_size / 1024, 1) }} KB</div>
                                    </div>
                                </div>
                                <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-[11px] font-medium">
                                    Unduh
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="manuscript_file" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                    {{ $manuscript->manuscriptFiles->where('file_type', 'manuscript')->count() > 0 ? 'Ganti File Naskah' : 'Upload File Naskah' }}
                </label>
                <input type="file" id="manuscript_file" name="manuscript_file" accept=".pdf"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('manuscript_file') border-red-500 @enderror">
                <p class="mt-1.5 text-[10px] text-slate-500">Format: PDF. Maksimal ukuran: 2 MB. File baru akan menggantikan file sebelumnya.</p>
                @error('manuscript_file')
                    <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>
        @endif

        <!-- Keywords Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-violet-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                        <line x1="7" y1="7" x2="7.01" y2="7" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Kata Kunci</div>
                    <div class="text-[11px] text-slate-500">Tambahkan kata kunci untuk naskah Anda</div>
                </div>
            </div>

            <div id="keywords-container" class="space-y-3">
                @if($manuscript->manuscriptKeywords->count() > 0)
                    @foreach($manuscript->manuscriptKeywords as $index => $keyword)
                        <div class="keyword-row flex items-center gap-3">
                            <input type="text" name="keywords[]" value="{{ $keyword->keyword }}"
                                class="flex-1 px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="Kata kunci">
                            <button type="button" class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors" onclick="addKeyword()">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                @else
                    <div class="keyword-row flex items-center gap-3">
                        <input type="text" name="keywords[]"
                            class="flex-1 px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                            placeholder="Kata kunci pertama">
                        <button type="button" class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors" onclick="addKeyword()">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <div id="additional-keywords" class="mt-3 space-y-3">
            </div>
        </div>

        <!-- Authors Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Penulis</div>
                    <div class="text-[11px] text-slate-500">Tambahkan informasi penulis naskah</div>
                </div>
            </div>

            <div id="authors-container" class="space-y-4">
                @if($manuscript->manuscriptAuthors->count() > 0)
                    @foreach($manuscript->manuscriptAuthors as $index => $author)
                        <div class="author-row p-4 bg-slate-50 rounded-xl border border-slate-200" data-index="{{ $index }}">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Penulis #{{ $index + 1 }}</span>
                                @if($manuscript->manuscriptAuthors->count() > 1)
                                    <button type="button" class="text-red-500 hover:text-red-700 transition-colors" onclick="this.closest('.author-row').remove()">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                    <input type="text" name="authors[{{ $index }}][name]" value="{{ $author->name }}" required
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                                        placeholder="Nama penulis">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-1">Email <span class="text-red-500">*</span></label>
                                    <input type="email" name="authors[{{ $index }}][email]" value="{{ $author->email }}" required
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                                        placeholder="email@example.com">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-1">Institusi</label>
                                    <input type="text" name="authors[{{ $index }}][institution]" value="{{ $author->institution }}"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                                        placeholder="Nama institusi">
                                </div>
                                <div class="flex items-end">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="authors[{{ $index }}][is_corresponding]" value="1" {{ $author->is_corresponding ? 'checked' : '' }}
                                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-[11px] font-medium text-slate-600">Penulis correspondence</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <button type="button" onclick="addAuthor()" class="mt-4 flex items-center gap-2 text-blue-600 hover:text-blue-700 text-[12px] font-semibold transition-colors">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Penulis
            </button>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="px-6 py-3 border border-slate-200 rounded-xl text-[13px] font-semibold text-slate-600 hover:bg-slate-50 transition-colors no-underline">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-primary rounded-xl text-[13px] font-bold text-white shadow-btn hover:-translate-y-0.5 transition-all">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <script>
        let authorIndex = {{ $manuscript->manuscriptAuthors->count() > 0 ? $manuscript->manuscriptAuthors->count() : 0 }};

        function addKeyword() {
            const container = document.getElementById('additional-keywords');
            const div = document.createElement('div');
            div.className = 'keyword-row flex items-center gap-3';
            div.innerHTML = `
                <input type="text" name="keywords[]" 
                    class="flex-1 px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                    placeholder="Kata kunci tambahan">
                <button type="button" class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors" onclick="this.parentElement.remove()">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M5 12h14" />
                    </svg>
                </button>
            `;
            container.appendChild(div);
        }

        function addAuthor() {
            authorIndex++;
            const container = document.getElementById('authors-container');
            const div = document.createElement('div');
            div.className = 'author-row p-4 bg-slate-50 rounded-xl border border-slate-200';
            div.innerHTML = `
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide">Penulis #${authorIndex + 1}</span>
                    <button type="button" class="text-red-500 hover:text-red-700 transition-colors" onclick="this.closest('.author-row').remove()">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="authors[${authorIndex}][name]" required
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                            placeholder="Nama penulis">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="authors[${authorIndex}][email]" required
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                            placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Institusi</label>
                        <input type="text" name="authors[${authorIndex}][institution]"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] focus:outline-none focus:border-blue-500"
                            placeholder="Nama institusi">
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="authors[${authorIndex}][is_corresponding]" value="1"
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-[11px] font-medium text-slate-600">Penulis correspondence</span>
                        </label>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
    </script>
@endsection
