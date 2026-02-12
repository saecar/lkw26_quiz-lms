<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ isset($question) ? 'Soal '.$questionNumber : 'Soal' }} - {{ $quiz->title }} - {{ config('app.name', 'Quiz LMS') }}</title> --}}

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }

        /* Sidebar */
        .question-sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            width: 300px;
            background: white;
            box-shadow: 3px 0 15px rgba(0,0,0,0.08);
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s;
        }

        .question-sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .question-sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        .sidebar-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .sidebar-section {
            padding: 1.25rem;
            border-bottom: 1px solid #e9ecef;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #6c757d;
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }

        .sidebar-section-title i {
            margin-right: 0.5rem;
        }

        /* Quiz Info Compact */
        .quiz-compact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .quiz-compact-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .quiz-compact-meta {
            font-size: 0.75rem;
            opacity: 0.9;
            display: flex;
            justify-content: space-between;
        }

        /* Question Grid Navigation */
        .question-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0.5rem;
        }

        .question-number {
            aspect-ratio: 1;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #495057;
            background: white;
            position: relative;
        }

        .question-number:hover {
            border-color: #667eea;
            color: #667eea;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .question-number.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .question-number.answered::after {
            content: '';
            position: absolute;
            top: 2px;
            right: 2px;
            width: 8px;
            height: 8px;
            background: #28a745;
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Quick Actions */
        .quick-action {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .quick-action i {
            width: 24px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        .quick-action:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Main Content */
        .main-content {
            margin-left: 300px;
            padding: 2rem;
            min-height: calc(100vh - 56px);
        }

        /* Question Card */
        .question-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: none;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .question-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border: none;
        }

        .question-text {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* Answer Card */
        .answer-card {
            background: white;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .answer-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        .answer-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            padding: 1rem 1.25rem;
            border-bottom: 2px solid #e9ecef;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .answer-body {
            padding: 1.25rem;
        }

        .answer-text {
            background: #f8f9fa;
            padding: 1rem 1.25rem;
            border-radius: 10px;
            border-left: 4px solid #667eea;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Navigation Buttons */
        .nav-button {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .nav-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Breadcrumb */
        .custom-breadcrumb {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        /* Progress Bar */
        .question-progress {
            background: #e9ecef;
            height: 8px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .question-progress-bar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            height: 100%;
            transition: width 0.3s;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .question-sidebar {
                transform: translateX(-100%);
            }

            .question-sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .question-grid {
                grid-template-columns: repeat(5, 1fr);
            }

            .sidebar-toggle {
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 1001;
                width: 56px;
                height: 56px;
                border-radius: 50%;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
            }
        }

        @media (min-width: 992px) {
            .sidebar-toggle {
                display: none;
            }
        }

        /* Badge */
        .custom-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('quiz.dashboard') }}">
                <i class="fas fa-graduation-cap"></i> {{ config('app.name', 'Quiz LMS') }}
            </a>
            <div class="ms-auto">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="question-sidebar" id="questionSidebar">
        <!-- Header -->
        <div class="sidebar-header">
            <div class="d-flex align-items-center mb-2">
                <i class="fas fa-question-circle fa-2x me-2"></i>
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Navigasi Soal</div>
                    <div style="font-size: 1rem; font-weight: 700;">
                        @if(isset($questionNumber))
                            Soal {{ $questionNumber }} / {{ $questions->count() }}
                        @else
                            Daftar Soal
                        @endif
                    </div>
                </div>
            </div>
            
            @if(isset($questionNumber) && $questions->count() > 0)
            <div class="question-progress">
                <div class="question-progress-bar" style="width: {{ ($questionNumber / $questions->count()) * 100 }}%"></div>
            </div>
            @endif
        </div>

        <!-- Quiz Info -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">
                <i class="fas fa-clipboard-list"></i> Quiz Info
            </div>
            <div class="quiz-compact-info">
                <div class="quiz-compact-title">{{ $quiz->title }}</div>
                <div class="quiz-compact-meta">
                    {{-- <span><i class="fas fa-question-circle"></i> {{ $questions->count() }} Soal</span>  --}}
                    <span><i class="fas fa-user"></i> {{ $quiz->user->name }}</span>
                </div>
            </div>
        </div>

        <!-- Question Grid Navigation -->
        @if(isset($questions) && $questions->count() > 0)
        <div class="sidebar-section">
            <div class="sidebar-section-title">
                <i class="fas fa-th"></i> Navigasi Soal
            </div>
            {{-- <div class="question-grid">
                @foreach($questions as $index => $q)
                    <a href="{{ route('question.show', [$quiz, $q, 'num' => $index + 1]) }}" 
                       class="question-number {{ isset($question) && $question->id === $q->id ? 'active' : '' }} {{ $q->answers->count() > 0 ? 'answered' : '' }}"
                       title="Soal {{ $index + 1 }}{{ $q->answers->count() > 0 ? ' ('.($q->answers->count()).' jawaban)' : '' }}">
                        {{ $index + 1 }}
                    </a>
                @endforeach
            </div> --}}
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-circle text-success" style="font-size: 0.5rem;"></i> 
                    = Ada jawaban
                </small>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">
                <i class="fas fa-bolt"></i> Aksi Cepat
            </div>
            <a href="{{ route('quiz.show', $quiz->id) }}" class="quick-action btn btn-outline-success">
                <i class="fas fa-eye"></i>
                <span>Detail Quiz</span>
            </a>
            <a href="{{ route('question.index', $quiz) }}" class="quick-action btn btn-outline-info">
                <i class="fas fa-list"></i>
                <span>Daftar Soal</span>
            </a>
            <a href="{{ route('question.create', $quiz) }}" class="quick-action btn btn-outline-primary">
                <i class="fas fa-plus"></i>
                <span>Tambah Soal</span>
            </a>
        </div>

        <!-- Current Question Actions -->
        @if(isset($question))
        <div class="sidebar-section">
            <div class="sidebar-section-title">
                <i class="fas fa-cog"></i> Soal Ini
            </div>
            <a href="{{ route('question.edit', [$quiz, $question]) }}" class="quick-action btn btn-outline-warning">
                <i class="fas fa-edit"></i>
                <span>Edit Soal</span>
            </a>
            <form action="{{ route('question.destroy', [$quiz, $question]) }}" 
                  method="POST" 
                  onsubmit="return confirm('Yakin hapus soal ini?')">
                @csrf   
                @method('DELETE')
                <button type="submit" class="quick-action btn btn-outline-danger w-100 text-start">
                    <i class="fas fa-trash"></i>
                    <span>Hapus Soal</span>
                </button>
            </form>
        </div>
        @endif

        <!-- Back Navigation -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">
                <i class="fas fa-arrow-left"></i> Kembali
            </div>
            <a href="{{ route('quiz.dashboard') }}" class="quick-action btn btn-outline-secondary">
                <i class="fas fa-clipboard-list"></i>
                <span>Daftar Quiz</span>
            </a>
        </div>
    </div>

    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        @yield('question-content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('questionSidebar').classList.toggle('show');
        }

        // Auto hide alerts
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Left arrow = prev
            if (e.key === 'ArrowLeft') {
                const prevBtn = document.querySelector('.btn-prev-question');
                if (prevBtn && !prevBtn.disabled) {
                    prevBtn.click();
                }
            }
            // Right arrow = next
            if (e.key === 'ArrowRight') {
                const nextBtn = document.querySelector('.btn-next-question');
                if (nextBtn && !nextBtn.disabled) {
                    nextBtn.click();
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>