@extends('layouts.question')

@section('question-content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="custom-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quiz.dashboard') }}"><i class="fas fa-clipboard-list"></i> Daftar Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quiz.show', $quiz) }}">{{ Str::limit($quiz->title, 30) }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('question.index', $quiz) }}">Daftar Soal</a></li>
        <li class="breadcrumb-item active">Tambah Soal</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="question-card">
    <div class="question-card-header">
        <div class="d-flex align-items-center">
            <i class="fas fa-plus-circle fa-2x me-3"></i>
            <div>
                <h4 class="mb-1">Tambah Soal Essay Baru</h4>
                <p class="mb-0 opacity-75" style="font-size: 0.9rem;">
                    <i class="fas fa-clipboard-list"></i> {{ $quiz->title }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Alert Info -->
<div class="alert alert-info border-0 shadow-sm" style="border-radius: 12px;">
    <div class="d-flex align-items-start">
        <i class="fas fa-info-circle fa-2x me-3 mt-1"></i>
        <div>
            <h6 class="alert-heading mb-2">
                <i class="fas fa-lightbulb"></i> Tips Membuat Soal Essay
            </h6>
            <ul class="mb-0" style="font-size: 0.9rem;">
                <li>Buat pertanyaan yang jelas dan spesifik</li>
                <li>Gunakan kata tanya yang tepat (Jelaskan, Uraikan, Bandingkan, dll)</li>
                <li>Pastikan pertanyaan sesuai dengan materi yang diajarkan</li>
                <li>Soal essay memerlukan jawaban berupa uraian/penjelasan dari siswa</li>
            </ul>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="question-card">
    <div class="card-body p-4">
        <form action="{{ route('question.store', $quiz) }}" method="POST" id="questionForm">
            @csrf

            <!-- Question Text -->
            <div class="mb-4">
                <label for="question_text" class="form-label fw-bold">
                    <i class="fas fa-question-circle text-primary"></i> 
                    Pertanyaan Essay <span class="text-danger">*</span>
                </label>
                <textarea 
                    class="form-control form-control-lg @error('question_text') is-invalid @enderror" 
                    id="question_text" 
                    name="question_text" 
                    rows="8" 
                    placeholder="Contoh: Jelaskan perbedaan antara fotosintesis dan respirasi pada tumbuhan beserta contohnya!"
                    style="border-radius: 12px; border: 2px solid #e9ecef; font-size: 1rem;"
                    required>{{ old('question_text') }}</textarea>
                
                @error('question_text')
                    <div class="invalid-feedback">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror

                <div class="form-text mt-2">
                    <i class="fas fa-keyboard"></i> 
                    <span id="charCount">0</span> karakter | 
                    Min. 10 karakter untuk pertanyaan yang jelas
                </div>
            </div>

            <!-- Question Type Info -->
            <div class="alert alert-light border-2 mb-4" style="border-radius: 12px; border-color: #667eea;">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <i class="fas fa-file-alt fa-3x" style="color: #667eea;"></i>
                    </div>
                    <div class="col-md-10">
                        <h6 class="mb-2"><i class="fas fa-info-circle"></i> Jenis Soal: Essay</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                            Soal ini berbentuk <strong>essay/uraian</strong> tanpa pilihan jawaban. 
                            Siswa akan menjawab dengan menuliskan penjelasan atau uraian lengkap.
                            Tidak ada kunci jawaban atau penilaian otomatis untuk soal essay.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Preview Section -->
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-eye text-success"></i> Preview Soal
                </label>
                <div class="question-text" id="questionPreview">
                    <em class="text-muted">Preview pertanyaan akan muncul di sini...</em>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <div>
                    <a href="{{ route('question.index', $quiz) }}" class="btn btn-outline-secondary nav-button">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="d-flex gap-2">
                    <button type="reset" class="btn btn-outline-warning nav-button" onclick="resetForm()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary nav-button" id="submitBtn">
                        <i class="fas fa-save"></i> Simpan Soal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Additional Info Card -->
<div class="row">
    <div class="col-md-6">
        <div class="question-card">
            <div class="card-body">
                <h6 class="mb-3">
                    <i class="fas fa-chart-line text-primary"></i> Statistik Quiz
                </h6>
                <div class="d-flex justify-content-around text-center">
                    <div>
                        {{-- <div class="fs-3 fw-bold text-primary">{{ $quiz->questions->count() }}</div> --}}
                        <small class="text-muted">Soal Saat Ini</small>
                    </div>
                    <div class="border-start"></div>
                    <div>
                        <div class="fs-3 fw-bold text-success">
                            {{-- {{ $quiz->questions->count() + 1 }} --}}
                        </div>
                        <small class="text-muted">Setelah Ditambah</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="question-card">
            <div class="card-body">
                <h6 class="mb-3">
                    <i class="fas fa-lightbulb text-warning"></i> Tips Cepat
                </h6>
                <ul class="mb-0" style="font-size: 0.9rem;">
                    <li>Gunakan kata kunci yang jelas</li>
                    <li>Hindari pertanyaan yang ambigu</li>
                    <li>Sesuaikan dengan tingkat kesulitan siswa</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Character Counter
const questionText = document.getElementById('question_text');
const charCount = document.getElementById('charCount');
const questionPreview = document.getElementById('questionPreview');
const submitBtn = document.getElementById('submitBtn');

questionText.addEventListener('input', function() {
    const length = this.value.length;
    charCount.textContent = length;
    
    // Update preview
    if (length > 0) {
        questionPreview.innerHTML = this.value;
        questionPreview.classList.remove('text-muted');
    } else {
        questionPreview.innerHTML = '<em class="text-muted">Preview pertanyaan akan muncul di sini...</em>';
    }
    
    // Validation
    if (length < 10) {
        charCount.parentElement.classList.add('text-danger');
        charCount.parentElement.classList.remove('text-success');
        submitBtn.disabled = true;
    } else {
        charCount.parentElement.classList.remove('text-danger');
        charCount.parentElement.classList.add('text-success');
        submitBtn.disabled = false;
    }
});

// Form Reset
function resetForm() {
    questionText.value = '';
    charCount.textContent = '0';
    questionPreview.innerHTML = '<em class="text-muted">Preview pertanyaan akan muncul di sini...</em>';
    charCount.parentElement.classList.remove('text-danger', 'text-success');
    submitBtn.disabled = true;
}

// Form Validation
document.getElementById('questionForm').addEventListener('submit', function(e) {
    const text = questionText.value.trim();
    
    if (text.length < 10) {
        e.preventDefault();
        alert('Pertanyaan minimal 10 karakter!');
        questionText.focus();
        return false;
    }
    
    // Confirm submission
    if (!confirm('Yakin ingin menyimpan soal ini?')) {
        e.preventDefault();
        return false;
    }
    
    // Disable button to prevent double submit
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
});

// Auto-focus on load
window.addEventListener('load', function() {
    questionText.focus();
});
</script>
@endpush

@push('styles')
<style>
/* Custom Form Styles */
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

.form-control-lg {
    font-size: 1rem;
    padding: 1rem;
}

.nav-button {
    min-width: 120px;
}

/* Animation for preview */
#questionPreview {
    transition: all 0.3s ease;
}

/* Disable state */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endpush
@endsection