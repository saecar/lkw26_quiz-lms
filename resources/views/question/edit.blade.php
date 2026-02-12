@extends('layouts.question')

@section('question-content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="custom-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quiz.dashboard') }}"><i class="fas fa-clipboard-list"></i> Daftar Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quiz.show', $quiz) }}">{{ Str::limit($quiz->title, 30) }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('question.index', $quiz) }}">Daftar Soal</a></li>
        <li class="breadcrumb-item active">Edit Soal</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="question-card">
    <div class="question-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-edit fa-2x me-3"></i>
                <div>
                    <h4 class="mb-1">Edit Soal Essay</h4>
                    <p class="mb-0 opacity-75" style="font-size: 0.9rem;">
                        <i class="fas fa-clipboard-list"></i> {{ $quiz->title }}
                    </p>
                </div>
            </div>
            <div>
                <span class="custom-badge bg-warning">
                    <i class="fas fa-pen"></i> Mode Edit
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Alert Warning -->
<div class="alert alert-warning border-0 shadow-sm" style="border-radius: 12px;">
    <div class="d-flex align-items-start">
        <i class="fas fa-exclamation-triangle fa-2x me-3 mt-1"></i>
        <div>
            <h6 class="alert-heading mb-2">
                <i class="fas fa-info-circle"></i> Perhatian!
            </h6>
            <p class="mb-0" style="font-size: 0.9rem;">
                Mengubah pertanyaan soal tidak akan mempengaruhi jawaban yang sudah ada. 
                Siswa yang sudah menjawab akan tetap memiliki jawaban mereka tersimpan.
            </p>
        </div>
    </div>
</div>

<!-- Current Question Info -->
{{-- @if($question->answers->count() > 0)
<div class="alert alert-info border-0 shadow-sm" style="border-radius: 12px;">
    <div class="d-flex align-items-center">
        <i class="fas fa-users fa-2x me-3"></i>
        <div>
            <strong>{{ $question->answers->count() }} siswa</strong> sudah menjawab soal ini
            <small class="d-block text-muted mt-1">
                <i class="fas fa-clock"></i> Terakhir dijawab: {{ $question->answers->sortByDesc('created_at')->first()->created_at->diffForHumans() }}
            </small>
        </div>
    </div>
</div>
@endif --}}

<!-- Form Card -->
<div class="question-card">
    <div class="card-body p-4">
        <form action="{{ route('question.update', [$quiz, $question]) }}" method="POST" id="questionForm">
            @csrf
            @method('PUT')

            <!-- Original Question (Before Edit) -->
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-history text-secondary"></i> Pertanyaan Sebelumnya
                </label>
                <div class="p-3 bg-light border-2 border-start border-secondary" style="border-radius: 12px;">
                    <p class="mb-0 text-muted">{{ $question->question_text }}</p>
                </div>
            </div>

            <hr class="my-4">

            <!-- New Question Text -->
            <div class="mb-4">
                <label for="question_text" class="form-label fw-bold">
                    <i class="fas fa-question-circle text-primary"></i> 
                    Pertanyaan Baru <span class="text-danger">*</span>
                </label>
                <textarea 
                    class="form-control form-control-lg @error('question_text') is-invalid @enderror" 
                    id="question_text" 
                    name="question_text" 
                    rows="8" 
                    placeholder="Masukkan pertanyaan essay yang sudah diperbaiki..."
                    style="border-radius: 12px; border: 2px solid #e9ecef; font-size: 1rem;"
                    required>{{ old('question_text', $question->question_text) }}</textarea>
                
                @error('question_text')
                    <div class="invalid-feedback">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror

                <div class="form-text mt-2">
                    <i class="fas fa-keyboard"></i> 
                    <span id="charCount">{{ strlen(old('question_text', $question->question_text)) }}</span> karakter | 
                    Min. 10 karakter untuk pertanyaan yang jelas
                </div>
            </div>

            <!-- Preview Section -->
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-eye text-success"></i> Preview Pertanyaan Baru
                </label>
                <div class="question-text" id="questionPreview">
                    {{ old('question_text', $question->question_text) }}
                </div>
            </div>

            <!-- Change Detection -->
            <div id="changeIndicator" class="alert alert-success border-0 shadow-sm d-none" style="border-radius: 12px;">
                <i class="fas fa-check-circle"></i> Pertanyaan telah diubah dan siap disimpan
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <div>
                    <a href="{{ route('question.index', $quiz) }}" class="btn btn-outline-secondary nav-button">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-warning nav-button" onclick="resetForm()">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary nav-button" id="submitBtn">
                        <i class="fas fa-save"></i> Update Soal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- History Card -->
<div class="question-card">
    <div class="card-body">
        <h6 class="mb-3">
            <i class="fas fa-history text-primary"></i> Informasi Soal
        </h6>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-2">
                    <small class="text-muted">Dibuat:</small><br>
                    <strong>{{ $question->created_at->format('d M Y, H:i') }}</strong>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-2">
                    <small class="text-muted">Total Jawaban:</small><br>
                    {{-- <strong>{{ $question->answers->count() }} siswa</strong> --}}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Store original question
const originalQuestion = @json($question->question_text);

// Character Counter
const questionText = document.getElementById('question_text');
const charCount = document.getElementById('charCount');
const questionPreview = document.getElementById('questionPreview');
const submitBtn = document.getElementById('submitBtn');
const changeIndicator = document.getElementById('changeIndicator');

questionText.addEventListener('input', function() {
    const length = this.value.length;
    charCount.textContent = length;
    
    // Update preview
    if (length > 0) {
        questionPreview.textContent = this.value;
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
    
    // Check if changed
    if (this.value.trim() !== originalQuestion.trim()) {
        changeIndicator.classList.remove('d-none');
    } else {
        changeIndicator.classList.add('d-none');
    }
});

// Form Reset
function resetForm() {
    if (confirm('Reset ke pertanyaan awal?')) {
        questionText.value = originalQuestion;
        questionText.dispatchEvent(new Event('input'));
        changeIndicator.classList.add('d-none');
    }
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
    
    // Check if actually changed
    if (text === originalQuestion.trim()) {
        e.preventDefault();
        if (!confirm('Pertanyaan tidak ada perubahan. Yakin ingin menyimpan?')) {
            return false;
        }
    }
    
    // Confirm submission
    if (!confirm('Yakin ingin menyimpan perubahan soal ini?')) {
        e.preventDefault();
        return false;
    }
    
    // Disable button to prevent double submit
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
});

// Trigger initial input event to set character count
questionText.dispatchEvent(new Event('input'));

// Auto-focus on load
window.addEventListener('load', function() {
    questionText.focus();
    // Set cursor to end of text
    questionText.setSelectionRange(questionText.value.length, questionText.value.length);
});

// Warn before leaving if there are unsaved changes
window.addEventListener('beforeunload', function(e) {
    if (questionText.value.trim() !== originalQuestion.trim()) {
        e.preventDefault();
        e.returnValue = '';
    }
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

/* Animation for preview and change indicator */
#questionPreview, #changeIndicator {
    transition: all 0.3s ease;
}

/* Disable state */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Highlight changes */
.form-control:invalid {
    border-color: #dc3545;
}

.form-control:valid {
    border-color: #28a745;
}
</style>
@endpush
@endsection