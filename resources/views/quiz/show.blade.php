@extends('layouts.quiz')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div class="flex items-start">
            <a href="{{ route('quiz.dashboard') }}" 
               class="mr-4 bg-gray-100 hover:bg-gray-200 p-2 rounded-lg transition duration-200 mt-1">
                <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-4xl font-bold text-gray-800">{{ $quiz->id }}</h1>
                <p class="text-gray-600 mt-2">Kelola soal-soal untuk quiz ini</p>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex gap-3">
            <a href="{{ route('question.create', $quiz) }}" 
               class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
                <svg class="inline h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Soal
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-pulse">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-green-700 font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Quiz Info -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Quiz Details Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-br from-purple-500 to-indigo-600 px-6 py-8 text-center">
                    <div class="mx-auto h-20 w-20 rounded-full bg-white flex items-center justify-center text-purple-600 text-3xl font-bold shadow-lg mb-4">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-white mb-1">Quiz #{{ $quiz->id }}</h2>
                    <p class="text-purple-100 text-sm">{{ $quiz->created_at->format('d M Y') }}</p>
                </div>

                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Deskripsi Quiz</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        {{ $quiz->description ?? 'Tidak ada deskripsi' }}
                    </p>

                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex items-center text-sm">
                            <svg class="h-5 w-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-xs text-gray-500">Total Soal</p>
                                {{-- <p class="font-bold text-gray-800">{{ $quiz->questions->count() }} Soal</p> --}}
                            </div>
                        </div>

                        <div class="flex items-center text-sm">
                            <svg class="h-5 w-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <div>
                                {{-- <p class="text-xs text-gray-500">Siswa yang Mengerjakan</p>
                                <p class="font-bold text-gray-800">
                                    {{ \App\Models\Answer::whereIn('question_id', $quiz->questions->pluck('id'))
                                        ->distinct('user_id')
                                        ->count('user_id') }} Siswa
                                </p> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                <h3 class="font-bold text-blue-900 mb-4 flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Quick Actions
                </h3>
                <div class="space-y-2">
                    <a href="{{ route('quiz.edit', $quiz) }}" 
                       class="block w-full bg-white hover:bg-gray-50 border border-blue-200 text-blue-700 font-semibold py-2 px-4 rounded-lg text-center transition duration-200">
                        <svg class="inline h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Quiz
                    </a>
                    <a href="{{ route('quiz.dashboard') }}" 
                       class="block w-full bg-white hover:bg-gray-50 border border-blue-200 text-blue-700 font-semibold py-2 px-4 rounded-lg text-center transition duration-200">
                        <svg class="inline h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Kembali ke Dashboard
                    </a>
                    <form action="{{ route('quiz.destroy', $quiz) }}" 
                          method="POST" 
                          {{-- onsubmit="return confirm('⚠️ PERHATIAN!\n\nYakin ingin menghapus quiz ini?\n\nSemua soal ({{ $quiz->questions->count() }} soal) dan jawaban siswa akan ikut terhapus!')"> --}}
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                            <svg class="inline h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus Quiz
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Questions List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                
                <!-- Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">
                            Daftar Soal 
                            <span class="ml-2 px-3 py-1 bg-purple-100 text-purple-800 text-sm font-bold rounded-full">
                                {{-- {{ $quiz->questions->count() }} Soal --}}
                            </span>
                        </h2>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                {{-- @dd($quiz->questions) --}}
                    @if($quiz->questions->count() > 0)
                        <div class="space-y-4">
                            @foreach($quiz->questions as $index => $question)
                            <div class="border-2 border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-purple-300 transition duration-300">
                                
                                <div class="flex justify-between items-start mb-4">
                                    <!-- Question Number -->
                                    <div class="flex items-center">
                                        <div class="bg-gradient-to-br from-purple-500 to-indigo-600 text-white font-bold w-10 h-10 rounded-full flex items-center justify-center mr-4 shadow-md">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-bold text-gray-800 text-lg mb-1">Soal {{ $index + 1 }}</h3>
                                            <p class="text-xs text-gray-500">ID: #{{ $question->id }}</p>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex gap-2 ml-4">
                                        <a href="/dashbord/{{ $quiz->id }}/questions/{{ $question->id }}/edit" 
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-bold py-2 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                                            <svg class="inline h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="/dashbord/{{ $quiz->id }}/questions/{{ $question->id }}" 
                                              method="POST" 
                                              onsubmit="return confirm('⚠️ Yakin ingin menghapus soal ini?\n\nSemua jawaban siswa untuk soal ini akan ikut terhapus!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-2 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                                                <svg class="inline h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Question Text -->
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-3">
                                    <p class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $question->question_text }}</p>
                                </div>

                                <!-- Footer Info -->
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Dibuat {{ $question->created_at->diffForHumans() }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        {{-- {{ $question->answers->count() }} Jawaban --}}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Soal</h3>
                            <p class="text-gray-500 mb-6">Mulai dengan menambahkan soal essay pertama untuk quiz ini</p>
                            <a href="{{ route('question.create', $quiz) }}" 
                               class="inline-flex items-center bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
                                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Tambah Soal Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Box -->
            {{-- @if($quiz->questions->count() > 0)
            <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-blue-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm text-blue-700">
                        <p class="font-bold mb-1">💡 Tips untuk Guru:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Soal essay memberikan siswa kebebasan untuk menjelaskan pemahaman mereka</li>
                            <li>Anda dapat melihat semua jawaban siswa setelah mereka mengerjakan quiz</li>
                            <li>Gunakan tombol "Edit" untuk memperbaiki soal kapan saja</li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif --}}
        </div>
    </div>

</div>
@endsection