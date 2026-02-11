@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header with Back Button -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <a href="{{ route('superadmin.index') }}" 
                   class="mr-4 bg-gray-100 hover:bg-gray-200 p-2 rounded-lg transition duration-200">
                    <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-gray-800">Detail User</h1>
                    <p class="text-gray-600 mt-2">Informasi lengkap tentang user ini</p>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex gap-3">
                <a href="{{ route('superadmin.edit', $user) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg shadow-md transform hover:scale-105 transition duration-200">
                    <svg class="inline h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit User
                </a>
                <form action="{{ route('superadmin.destroy', $user) }}" 
                      method="POST" 
                      onsubmit="return confirm('⚠️ PERHATIAN!\n\nAnda yakin ingin menghapus user:\n{{ $user->name }} ({{ $user->email }})\n\nSemua data terkait akan ikut terhapus!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg shadow-md transform hover:scale-105 transition duration-200">
                        <svg class="inline h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: User Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                
                <!-- Profile Header -->
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 px-6 py-8 text-center">
                    <!-- Avatar -->
                    <div class="mx-auto h-24 w-24 rounded-full bg-white flex items-center justify-center text-indigo-600 text-4xl font-bold shadow-lg mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-1">{{ $user->name }}</h2>
                    <p class="text-blue-100 text-sm">{{ $user->email }}</p>
                </div>

                <!-- Profile Info -->
                <div class="p-6 space-y-4">
                    <!-- Role Badge -->
                    <div class="text-center">
                        @if($user->role === 'superadmin')
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-red-100 text-red-800">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Superadmin
                            </span>
                        @elseif($user->role === 'guru')
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-purple-100 text-purple-800">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                </svg>
                                Guru
                            </span>
                        @else
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-green-100 text-green-800">
                                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                </svg>
                                Siswa
                            </span>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex items-center text-sm text-gray-600 mb-3">
                            <svg class="h-5 w-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Terdaftar Sejak</p>
                                <p class="font-semibold text-gray-700">{{ $user->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="h-5 w-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Terakhir Update</p>
                                <p class="font-semibold text-gray-700">{{ $user->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Description Card -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mt-6">
                <h3 class="font-bold text-blue-900 mb-3 flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Hak Akses {{ ucfirst($user->role) }}
                </h3>
                <ul class="text-sm text-blue-800 space-y-2">
                    @if($user->role === 'superadmin')
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Mengelola semua user (CRUD)
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Mengatur role user
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Akses penuh ke sistem
                        </li>
                    @elseif($user->role === 'guru')
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Membuat dan mengelola quiz
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Menambah soal essay
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Melihat jawaban siswa
                        </li>
                    @else
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Melihat daftar quiz
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Mengerjakan quiz
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 mr-2 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Melihat jawaban sendiri
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Right Column: Activity & Statistics -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Account Information Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Akun
                    </h2>
                </div>

                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">Nama Lengkap</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $user->name }}</dd>
                        </div>

                        <!-- Email -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">Email</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $user->email }}</dd>
                        </div>

                        <!-- Role -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">Role</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ ucfirst($user->role) }}</dd>
                        </div>

                        <!-- User ID -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">User ID</dt>
                            <dd class="text-lg font-semibold text-gray-900">#{{ $user->id }}</dd>
                        </div>

                        <!-- Created At -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">Tanggal Daftar</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $user->created_at->format('d F Y') }}</dd>
                        </div>

                        <!-- Updated At -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 mb-1">Terakhir Diupdate</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $user->updated_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Activity Statistics Card (jika guru atau siswa) -->
            @if($user->role === 'guru' || $user->role === 'siswa')
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Statistik Aktivitas
                    </h2>
                </div>

                <div class="p-6">
                    @if($user->role === 'guru')
                        <!-- Statistik Guru -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">{{ $user->quizzes->count() }}</div>
                                <div class="text-sm text-purple-800 font-semibold">Quiz Dibuat</div>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $user->quizzes->sum(fn($q) => $q->questions->count()) }}</div>
                                <div class="text-sm text-blue-800 font-semibold">Total Soal</div>
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">
                                    {{ \App\Models\Answer::whereIn('question_id', 
                                        $user->quizzes->flatMap(fn($q) => $q->questions->pluck('id'))
                                    )->distinct('user_id')->count('user_id') }}
                                </div>
                                <div class="text-sm text-green-800 font-semibold">Siswa Aktif</div>
                            </div>
                        </div>

                        <!-- List Quiz Guru -->
                        @if($user->quizzes->count() > 0)
                        <div class="mt-6">
                            <h3 class="font-bold text-gray-800 mb-3">Quiz yang Dibuat:</h3>
                            <div class="space-y-2">
                                @foreach($user->quizzes->take(5) as $quiz)
                                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $quiz->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $quiz->questions->count() }} soal • {{ $quiz->created_at->format('d M Y') }}</p>
                                    </div>
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">Quiz</span>
                                </div>
                                @endforeach
                                @if($user->quizzes->count() > 5)
                                <p class="text-sm text-gray-500 text-center">Dan {{ $user->quizzes->count() - 5 }} quiz lainnya...</p>
                                @endif
                            </div>
                        </div>
                        @endif

                    @elseif($user->role === 'siswa')
                        <!-- Statistik Siswa -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">
                                    {{ \App\Models\Answer::where('user_id', $user->id)->distinct('question_id')->count('question_id') }}
                                </div>
                                <div class="text-sm text-green-800 font-semibold">Soal Dijawab</div>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">
                                    {{ \App\Models\Answer::where('user_id', $user->id)
                                        ->with('question.quiz')
                                        ->get()
                                        ->pluck('question.quiz.id')
                                        ->unique()
                                        ->count() }}
                                </div>
                                <div class="text-sm text-blue-800 font-semibold">Quiz Dikerjakan</div>
                            </div>
                        </div>

                        <!-- Recent Answers -->
                        @php
                            $recentAnswers = \App\Models\Answer::where('user_id', $user->id)
                                ->with('question.quiz')
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp

                        @if($recentAnswers->count() > 0)
                        <div class="mt-6">
                            <h3 class="font-bold text-gray-800 mb-3">Aktivitas Terakhir:</h3>
                            <div class="space-y-2">
                                @foreach($recentAnswers as $answer)
                                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $answer->question->quiz->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $answer->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Dijawab</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
            @endif

            <!-- Warning Card (untuk delete) -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-6">
                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="font-bold text-yellow-800 mb-2">⚠️ Peringatan Penghapusan User</h3>
                        <p class="text-sm text-yellow-700">
                            Menghapus user akan menghapus semua data terkait termasuk:
                        </p>
                        <ul class="text-sm text-yellow-700 mt-2 list-disc list-inside space-y-1">
                            @if($user->role === 'guru')
                                <li>Semua quiz yang dibuat ({{ $user->quizzes->count() }} quiz)</li>
                                <li>Semua soal dalam quiz tersebut</li>
                                <li>Semua jawaban siswa untuk quiz tersebut</li>
                            @elseif($user->role === 'siswa')
                                <li>Semua jawaban yang pernah dikerjakan</li>
                            @endif
                            <li>Data user tidak dapat dikembalikan</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection