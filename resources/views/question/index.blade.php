@extends('layouts.question')

@section('question-content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="custom-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quiz.dashboard') }}"><i class="fas fa-clipboard-list"></i> Daftar Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quiz.show', $quiz) }}">{{ Str::limit($quiz->title, 30) }}</a></li>
        <li class="breadcrumb-item active">Daftar Soal</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="question-card">
    <div class="question-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-list fa-2x me-3"></i>
                <div>
                    <h4 class="mb-1">Daftar Soal Essay</h4>
                    <p class="mb-0 opacity-75" style="font-size: 0.9rem;">
                        <i class="fas fa-clipboard-list"></i> {{ $quiz->title }}
                    </p>
                </div>
            </div>
            <a href="{{ route('question.create', $quiz) }}" class="btn btn-light btn-lg">
                <i class="fas fa-plus"></i> Tambah Soal
            </a>
        </div>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 12px;">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle fa-2x me-3"></i>
            <div>
                {{ session('success') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Quiz Summary Card -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="question-card">
            <div class="card-body text-center">
                <i class="fas fa-question-circle fa-3x mb-3" style="color: #667eea;"></i>
                {{-- <h3 class="mb-0">{{ $questions->count() }}</h3> --}}
                <p class="text-muted mb-0">Total Soal</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="question-card">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x mb-3 text-success"></i>
                <h3 class="mb-0">
                    {{-- {{ $questions->sum(function($q) { return $q->answers->count(); }) }} --}}
                </h3>
                <p class="text-muted mb-0">Total Jawaban</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="question-card">
            <div class="card-body text-center">
                <i class="fas fa-chart-line fa-3x mb-3 text-info"></i>
                <h3 class="mb-0">
                    {{-- {{ $questions->count() > 0 ? number_format($questions->sum(function($q) { return $q->answers->count(); }) / $questions->count(), 1) : 0 }} --}}
                </h3>
                <p class="text-muted mb-0">Rata-rata Jawaban</p>
            </div>
        </div>
    </div>
</div>

<!-- Questions List -->
@if($questions->count() > 0)
    <div class="question-card">
        <div class="card-body p-0">
            @foreach($questions as $index => $question)
                <div class="question-item {{ $loop->last ? '' : 'border-bottom' }}" style="padding: 1.5rem;">
                    <div class="row align-items-center">
                        <!-- Number Badge -->
                        <div class="col-auto">
                            <div class="question-number-badge">
                                {{ $index + 1 }}
                            </div>
                        </div>

                        <!-- Question Content -->
                        <div class="col">
                            <div class="question-content">
                                <h6 class="mb-2">
                                    <i class="fas fa-question-circle text-primary"></i> 
                                    Soal {{ $index + 1 }}
                                </h6>
                                <p class="mb-2 text-dark">{{ $question->question_text }}</p>
                                
                                <div class="d-flex gap-3 flex-wrap">
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> 
                                        {{ $question->created_at->format('d M Y, H:i') }}
                                    </small>
                                    {{-- <small class="{{ $question->answers->count() > 0 ? 'text-success' : 'text-muted' }}"> --}}
                                        <i class="fas fa-users"></i> 
                                        {{-- <strong>{{ $question->answers->count() }}</strong> jawaban --}}
                                    </small>
                                    {{-- @if($question->answers->count() > 0)
                                        <small class="text-info">
                                            <i class="fas fa-user-check"></i> 
                                            Terakhir dijawab {{ $question->answers->sortByDesc('created_at')->first()->created_at->diffForHumans() }}
                                        </small>
                                    @endif --}}
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="col-auto">
                            <div class="btn-group" role="group">
                                <a href="{{ route('question.show', [$quiz, $question, 'num' => $index + 1]) }}" 
                                   class="btn btn-success btn-sm" 
                                   title="Lihat Jawaban"
                                   data-bs-toggle="tooltip">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('question.edit', [$quiz, $question]) }}" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit Soal"
                                   data-bs-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-danger btn-sm" 
                                        title="Hapus Soal"
                                        data-bs-toggle="tooltip"
                                        onclick="deleteQuestion({{ $quiz->id }}, {{ $question->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- <!-- Answer Preview (if exists) -->
                    @if($question->answers->count() > 0)
                        <div class="mt-3 pt-3 border-top">
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#answers-{{ $question->id }}">
                                <i class="fas fa-chevron-down"></i> Lihat Preview Jawaban ({{ $question->answers->count() }})
                            </button>
                            
                            <div class="collapse mt-3" id="answers-{{ $question->id }}">
                                <div class="row g-2">
                                    @foreach($question->answers->take(3) as $answer)
                                        <div class="col-md-4">
                                            <div class="card border">
                                                <div class="card-body p-2">
                                                    <small class="fw-bold d-block mb-1">
                                                        <i class="fas fa-user"></i> {{ $answer->user->name }}
                                                    </small>
                                                    <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                        {{ Str::limit($answer->answer_text, 100) }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($question->answers->count() > 3)
                                        <div class="col-12">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle"></i> 
                                                Dan {{ $question->answers->count() - 3 }} jawaban lainnya...
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif --}}
                </div>
            @endforeach
        </div>
    </div>
@else
    <!-- Empty State -->
    <div class="question-card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-4"></i>
            <h5 class="text-muted mb-3">Belum Ada Soal</h5>
            <p class="text-muted mb-4">
                Quiz ini belum memiliki soal. Mulai buat soal pertama untuk quiz Anda!
            </p>
            <a href="{{ route('question.create', $quiz) }}" class="btn btn-primary btn-lg nav-button">
                <i class="fas fa-plus"></i> Buat Soal Pertama
            </a>
        </div>
    </div>
@endif

<!-- Delete Form (Hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
});

// Delete Question Function
function deleteQuestion(quizId, questionId) {
    if (confirm('Yakin ingin menghapus soal ini?\n\nJawaban siswa juga akan ikut terhapus!')) {
        const form = document.getElementById('deleteForm');
        form.action = `/guru/quiz/${quizId}/question/${questionId}`;
        form.submit();
    }
}
</script>
@endpush

@push('styles')
<style>
/* Question Number Badge */
.question-number-badge {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Question Item Hover */
.question-item {
    transition: all 0.3s;
}

.question-item:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

/* Button Group */
.btn-group .btn {
    padding: 0.5rem 0.75rem;
}

.btn-group .btn i {
    font-size: 0.875rem;
}
</style>
@endpush
@endsection