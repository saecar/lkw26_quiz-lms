@extends('layouts.question')

@section('question-content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="custom-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('quiz.dashboard') }}"><i class="fas fa-clipboard-list"></i> Daftar Quiz</a></li>
        <li class="breadcrumb-item"><a href="{{ route('quiz.show', $quiz->id) }}">{{ Str::limit($quiz->title, 30) }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('question.index', $quiz) }}">Daftar Soal</a></li>
        {{-- <li class="breadcrumb-item active">Soal {{ $questionNumber }}</li> --}}
    </ol>
</nav>

<!-- Page Header -->
<div class="question-card">
    <div class="question-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-question-circle fa-2x me-3"></i>
                <div>
                    {{-- <h4 class="mb-1">Soal {{ $questionNumber }} dari {{ $quiz->questions->count() }}</h4> --}}
                    <p class="mb-0 opacity-75" style="font-size: 0.9rem;">
                        <i class="fas fa-clipboard-list"></i> {{ $quiz->title }}
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <span class="custom-badge bg-info">
                    {{-- <i class="fas fa-users"></i> {{ $question->answers->count() }} Jawaban --}}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Question Card -->
<div class="question-card">
    <div class="card-body p-0">
        <!-- Question Header -->
        <div class="p-4 border-bottom" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);">
            <h6 class="mb-3">
                <i class="fas fa-question"></i> Pertanyaan:
            </h6>
            <div class="question-text">
                {{-- {{ $question->question_text }} --}}
            </div>
        </div>

        <!-- Question Meta -->
        <div class="p-4 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">
                        <i class="fas fa-calendar-alt"></i> Dibuat
                    </small>
                    {{-- <strong>{{ $question->created_at?->format('d M Y, H:i') }}</strong> --}}
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">
                        <i class="fas fa-users"></i> Total Jawaban
                    </small>
                    {{-- <strong class="text-success">{{ $question->answers->count() }} siswa</strong> --}}
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">
                        <i class="fas fa-clock"></i> Terakhir Dijawab
                    </small>
                    <strong>
                        {{-- @if($question->answers->count() > 0)
                            {{ $question->answers->sortByDesc('created_at')->first()->created_at->diffForHumans() }}
                        @else
                            <span class="text-muted">Belum ada</span>
                        @endif --}}
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Buttons -->
@if($quiz->questions->count() > 1)
<div class="question-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Previous Button -->
            <div>
                @if($prevQuestion)
                    <a href="{{ route('question.show', [$quiz, $prevQuestion, 'num' => $questionNumber - 1]) }}" 
                       class="btn btn-secondary nav-button btn-prev-question">
                        <i class="fas fa-arrow-left"></i> Soal Sebelumnya
                    </a>
                @else
                    <button class="btn btn-secondary nav-button" disabled>
                        <i class="fas fa-arrow-left"></i> Soal Sebelumnya
                    </button>
                @endif
            </div>

            <!-- Quick Navigation -->
            <div class="text-center">
                <small class="text-muted d-block mb-2">
                    <i class="fas fa-map-signs"></i> Navigasi Cepat
                </small>
                <div class="btn-group" role="group">
                    @foreach($quiz->questions as $index => $q)
                        @if($index < 10)
                            <a href="{{ route('question.show', [$quiz, $q, 'num' => $index + 1]) }}" 
                               class="btn btn-sm {{ $q->id === $question->id ? 'btn-primary' : 'btn-outline-primary' }}">
                                {{ $index + 1 }}
                            </a>
                        @endif
                    @endforeach
                    @if($quiz->questions->count() > 10)
                        <button class="btn btn-sm btn-outline-secondary" disabled>...</button>
                    @endif
                </div>
            </div>

            <!-- Next Button -->
            <div>
                @if($nextQuestion)
                    <a href="{{ route('question.show', [$quiz, $nextQuestion, 'num' => $questionNumber + 1]) }}" 
                       class="btn btn-secondary nav-button btn-next-question">
                        Soal Berikutnya <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <button class="btn btn-secondary nav-button" disabled>
                        Soal Berikutnya <i class="fas fa-arrow-right"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Answers Section -->
<div class="question-card">
    <div class="question-card-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-file-alt fa-2x me-3"></i>
                <div>
                    <h5 class="mb-0">Jawaban Siswa</h5>
                </div>
            </div>
            {{-- @if($question->answers->count() > 0)
                <div class="d-flex gap-2">
                    <button class="btn btn-light btn-sm" onclick="expandAll()">
                        <i class="fas fa-expand"></i> Expand All
                    </button>
                    <button class="btn btn-light btn-sm" onclick="collapseAll()">
                        <i class="fas fa-compress"></i> Collapse All
                    </button>
                </div>
            @endif --}}
        </div>
    </div>

    <div class="card-body p-4">
        {{-- @if($question->answers->count() > 0)
            <!-- Filter & Sort -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label small text-muted">
                        <i class="fas fa-filter"></i> Filter Siswa
                    </label>
                    <input type="text" class="form-control" id="searchStudent" placeholder="Cari nama siswa...">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted">
                        <i class="fas fa-sort"></i> Urutkan
                    </label>
                    <select class="form-select" id="sortAnswer">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="name-asc">Nama A-Z</option>
                        <option value="name-desc">Nama Z-A</option>
                    </select>
                </div>
            </div>

            <!-- Answers List -->
            <div id="answersList">
                @foreach($question->answers->sortByDesc('created_at') as $index => $answer)
                    <div class="answer-card mb-3" 
                         data-student-name="{{ strtolower($answer->user->name) }}"
                         data-created="{{ $answer->created_at->timestamp }}">
                        <div class="answer-header" style="cursor: pointer;" onclick="toggleAnswer({{ $answer->id }})">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="answer-number me-3">
                                        {{ $index + 1 }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0">
                                            <i class="fas fa-user-circle text-primary"></i> 
                                            <strong>{{ $answer->user->name }}</strong>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> 
                                            {{ $answer->created_at->format('d M Y, H:i') }}
                                            <span class="ms-2 badge bg-light text-dark">
                                                {{ $answer->created_at->diffForHumans() }}
                                            </span>
                                        </small>
                                    </div>
                                </div>
                                <div>
                                    <i class="fas fa-chevron-down toggle-icon"></i>
                                </div>
                            </div>
                        </div>
                        <div class="answer-body collapse" id="answer-{{ $answer->id }}">
                            <div class="answer-text">
                                {{ $answer->answer_text }}
                            </div>
                            <div class="mt-3 pt-3 border-top">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Panjang jawaban: <strong>{{ strlen($answer->answer_text) }}</strong> karakter |
                                    Kata: <strong>{{ str_word_count($answer->answer_text) }}</strong>
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="alert alert-info border-0 mt-4" style="border-radius: 12px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-bar fa-2x me-3"></i>
                    <div>
                        <strong>Statistik Jawaban:</strong><br>
                        Total <strong>{{ $question->answers->count() }}</strong> siswa telah menjawab soal ini. 
                        Rata-rata panjang jawaban: <strong>{{ number_format($question->answers->avg(function($a) { return strlen($a->answer_text); }), 0) }}</strong> karakter.
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-4"></i>
                <h5 class="text-muted mb-2">Belum Ada Jawaban</h5>
                <p class="text-muted mb-0">
                    Belum ada siswa yang menjawab soal ini.<br>
                    Jawaban akan muncul di sini setelah siswa mengerjakan quiz.
                </p>
            </div>
        @endif --}}
    </div>
</div>

@push('scripts')
<script>
// Toggle individual answer
function toggleAnswer(answerId) {
    const element = document.getElementById('answer-' + answerId);
    const icon = element.previousElementSibling.querySelector('.toggle-icon');
    
    if (element.classList.contains('show')) {
        element.classList.remove('show');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        element.classList.add('show');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}

// Expand all answers
function expandAll() {
    document.querySelectorAll('.answer-body').forEach(function(element) {
        element.classList.add('show');
    });
    document.querySelectorAll('.toggle-icon').forEach(function(icon) {
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    });
}

// Collapse all answers
function collapseAll() {
    document.querySelectorAll('.answer-body').forEach(function(element) {
        element.classList.remove('show');
    });
    document.querySelectorAll('.toggle-icon').forEach(function(icon) {
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    });
}

// Search student
document.getElementById('searchStudent')?.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.answer-card').forEach(function(card) {
        const studentName = card.getAttribute('data-student-name');
        if (studentName.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Sort answers
document.getElementById('sortAnswer')?.addEventListener('change', function() {
    const sortType = this.value;
    const container = document.getElementById('answersList');
    const cards = Array.from(container.querySelectorAll('.answer-card'));
    
    cards.sort(function(a, b) {
        switch(sortType) {
            case 'newest':
                return parseInt(b.getAttribute('data-created')) - parseInt(a.getAttribute('data-created'));
            case 'oldest':
                return parseInt(a.getAttribute('data-created')) - parseInt(b.getAttribute('data-created'));
            case 'name-asc':
                return a.getAttribute('data-student-name').localeCompare(b.getAttribute('data-student-name'));
            case 'name-desc':
                return b.getAttribute('data-student-name').localeCompare(a.getAttribute('data-student-name'));
        }
    });
    
    // Re-append sorted cards
    cards.forEach(function(card, index) {
        container.appendChild(card);
        // Update number
        card.querySelector('.answer-number').textContent = index + 1;
    });
});

// Auto-expand first 3 answers on load
window.addEventListener('load', function() {
    const answers = document.querySelectorAll('.answer-body');
    for (let i = 0; i < Math.min(3, answers.length); i++) {
        answers[i].classList.add('show');
        answers[i].previousElementSibling.querySelector('.toggle-icon').classList.remove('fa-chevron-down');
        answers[i].previousElementSibling.querySelector('.toggle-icon').classList.add('fa-chevron-up');
    }
});
</script>
@endpush

@push('styles')
<style>
/* Answer Number Badge */
.answer-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
}

/* Toggle Icon Animation */
.toggle-icon {
    transition: transform 0.3s;
}

.answer-header:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
}

/* Collapse Animation */
.collapse {
    transition: all 0.3s ease;
}

/* Search & Filter */
#searchStudent, #sortAnswer {
    border-radius: 10px;
    border: 2px solid #e9ecef;
}

#searchStudent:focus, #sortAnswer:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}
</style>
@endpush
@endsection