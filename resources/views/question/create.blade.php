@extends('layouts.app')

@section('content')

<style>
    /* Custom styles untuk form soal */
    .question-form-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .form-card {
        transition: all 0.3s ease;
    }
    
    .form-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    textarea.question-input {
        font-family: 'Poppins', sans-serif;
        line-height: 1.8;
    }
    
    .tip-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
    }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Breadcrumb / Back Button -->
    <div class="mb-6">
        <a href="{{ route('quiz.show', $quiz) }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800 font-semibold transition duration-200">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Quiz: {{ $quiz->title }}
        </a>
    </div>

    <!-- Header -->
    <div class="question-form-container rounded-2xl shadow-2xl p-8 mb-8 text-white">
        <div class="flex items-center mb-4">
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg p-4 rounded-xl mr-4">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h1 class="text-4xl font-bold mb-2">Tambah Soal Essay Baru</h1>
                <p class="text-white text-opacity-90">Buat pertanyaan essay untuk quiz: <span class="font-bold">{{ $quiz->title }}</span></p>
            </div>
        </div>

        <!-- Quiz Info -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Quiz ID</p>
                        <p class="text-2xl font-bold">#{{ $quiz->id }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Soal Saat Ini</p>
                        <p class="text-2xl font-bold">{{ $quiz->questions->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Soal Baru</p>
                        <p class="text-2xl font-bold">#{{ $quiz->questions->count() + 1 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Main Form (Left Column) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden form-card">
                
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-green-500 to-teal-600 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <svg class="h-7 w-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Formulir Soal Essay
                    </h2>
                    <p class="text-green-100 text-sm mt-1">Tulis pertanyaan yang menggugah pemikiran kritis siswa</p>
                </div>

                <!-- Form Body -->
                <form action="{{ route('questions.store', $quiz) }}" method="POST" class="p-8">
                    @csrf

                    <!-- Error Summary -->
                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-5 rounded-lg shadow-sm">
                            <div class="flex items-start">
                                <svg class="h-6 w-6 text-red-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <p class="font-bold text-red-800 mb-2">❌ Terdapat kesalahan pada form:</p>
                                    <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Question Number Info -->
                    <div class="mb-6 bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="bg-purple-500 text-white font-bold w-12 h-12 rounded-full flex items-center justify-center mr-4 text-xl">
                                {{ $quiz->questions->count() + 1 }}
                            </div>
                            <div>
                                <p class="font-bold text-purple-900">Soal Nomor {{ $quiz->questions->count() + 1 }}</p>
                                <p class="text-sm text-purple-700">Ini akan menjadi soal ke-{{ $quiz->questions->count() + 1 }} dalam quiz</p>
                            </div>
                        </div>
                    </div>

                    <!-- Teks Soal -->
                    <div class="mb-8">
                        <label for="question_text" class="block text-lg font-bold text-gray-800 mb-3">
                            <svg class="inline h-6 w-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            Teks Soal Essay <span class="text-red-500">*</span>
                        </label>
                        
                        <textarea name="question_text" 
                                  id="question_text" 
                                  rows="12"
                                  required
                                  autofocus
                                  class="question-input w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-green-200 focus:border-green-500 transition duration-200 @error('question_text') border-red-500 @enderror text-gray-800 shadow-sm"
                                  placeholder="Contoh soal yang baik:

Jelaskan dengan detail perbedaan antara variabel dan konstanta dalam pemrograman. Sertakan:
1. Definisi masing-masing
2. Perbedaan cara deklarasi
3. Kapan menggunakan variabel vs konstanta
4. Minimal 2 contoh penggunaan untuk setiap konsep

Jawaban Anda harus mencakup contoh kode program.">{{ old('question_text') }}</textarea>
                        
                        @error('question_text')
                            <p class="mt-3 text-sm text-red-600 flex items-center bg-red-50 p-2 rounded">
                                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                        
                        <div class="mt-3 flex items-start text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                            <svg class="h-5 w-5 mr-2 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <p>Siswa akan menjawab soal ini dalam bentuk essay panjang. Buat pertanyaan yang jelas dan terstruktur.</p>
                        </div>
                    </div>

                    <!-- Character Counter -->
                    <div class="mb-8 flex justify-between items-center text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                        <span>Panjang karakter:</span>
                        <span id="charCount" class="font-bold text-blue-600">0</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t-2 border-gray-100">
                        <a href="{{ route('quiz.show', $quiz) }}" 
                           class="inline-flex items-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 transform hover:scale-105">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batal
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white font-bold py-3 px-8 rounded-xl shadow-xl transition duration-200 transform hover:scale-105">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Soal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips Sidebar (Right Column) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Tips Card 1 -->
            <div class="tip-card border-2 border-blue-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-500 text-white p-3 rounded-xl mr-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">💡 Tips Soal Essay</h3>
                </div>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li class="flex items-start">
                        <span class="text-green-500 mr-2 text-lg">✓</span>
                        <span>Gunakan kata kerja <strong>Jelaskan, Analisis, Bandingkan, Evaluasi</strong></span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 mr-2 text-lg">✓</span>
                        <span>Berikan konteks dan kriteria penilaian yang jelas</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 mr-2 text-lg">✓</span>
                        <span>Hindari pertanyaan yang terlalu luas atau ambigu</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 mr-2 text-lg">✓</span>
                        <span>Buat pertanyaan bertingkat (dari mudah ke sulit)</span>
                    </li>
                </ul>
            </div>

            <!-- Tips Card 2 -->
            <div class="tip-card border-2 border-purple-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-500 text-white p-3 rounded-xl mr-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">📚 Kata Kunci</h3>
                </div>
                <div class="space-y-2">
                    <div class="bg-gradient-to-r from-purple-100 to-pink-100 px-3 py-2 rounded-lg">
                        <p class="text-xs text-purple-600 font-semibold">KOGNITIF TINGGI</p>
                        <p class="text-sm text-gray-700">Analisis, Evaluasi, Sintesis</p>
                    </div>
                    <div class="bg-gradient-to-r from-blue-100 to-indigo-100 px-3 py-2 rounded-lg">
                        <p class="text-xs text-blue-600 font-semibold">KOGNITIF SEDANG</p>
                        <p class="text-sm text-gray-700">Jelaskan, Bandingkan, Uraikan</p>
                    </div>
                    <div class="bg-gradient-to-r from-green-100 to-teal-100 px-3 py-2 rounded-lg">
                        <p class="text-xs text-green-600 font-semibold">KOGNITIF DASAR</p>
                        <p class="text-sm text-gray-700">Sebutkan, Identifikasi, Definisikan</p>
                    </div>
                </div>
            </div>

            <!-- Example Card -->
            <div class="tip-card border-2 border-green-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-center mb-4">
                    <div class="bg-green-500 text-white p-3 rounded-xl mr-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">📝 Contoh</h3>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm text-gray-700">
                    <p class="font-semibold text-green-800 mb-2">Soal yang BAIK:</p>
                    <p class="italic">"Analisis perbedaan antara OOP dan Procedural Programming. Jelaskan kelebihan dan kekurangan masing-masing dengan contoh kasus nyata."</p>
                    
                    <hr class="my-3 border-green-200">
                    
                    <p class="font-semibold text-red-800 mb-2">Soal yang KURANG BAIK:</p>
                    <p class="italic">"Apa itu OOP?"</p>
                    <p class="text-xs text-red-600 mt-1">❌ Terlalu singkat dan tidak menggugah pemikiran kritis</p>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Character counter
    const textarea = document.getElementById('question_text');
    const charCount = document.getElementById('charCount');
    
    textarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
        
        if (this.value.length < 50) {
            charCount.classList.remove('text-blue-600', 'text-green-600');
            charCount.classList.add('text-orange-600');
        } else if (this.value.length >= 50 && this.value.length < 200) {
            charCount.classList.remove('text-orange-600', 'text-green-600');
            charCount.classList.add('text-blue-600');
        } else {
            charCount.classList.remove('text-orange-600', 'text-blue-600');
            charCount.classList.add('text-green-600');
        }
    });
</script>

@endsection