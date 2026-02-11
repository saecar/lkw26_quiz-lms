@extends('layouts.app')

@section('content')

<style>
    /* Custom styles untuk form edit soal */
    .question-form-container {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Breadcrumb / Back Button -->
    <div class="mb-6">
        <a href="{{ route('quiz.show', $question->quiz) }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800 font-semibold transition duration-200">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Quiz: {{ $question->quiz->title }}
        </a>
    </div>

    <!-- Header -->
    <div class="question-form-container rounded-2xl shadow-2xl p-8 mb-8 text-white">
        <div class="flex items-center mb-4">
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg p-4 rounded-xl mr-4">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h1 class="text-4xl font-bold mb-2">Edit Soal Essay</h1>
                <p class="text-white text-opacity-90">Perbarui pertanyaan untuk quiz: <span class="font-bold">{{ $question->quiz->title }}</span></p>
            </div>
        </div>

        <!-- Question Info -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Question ID</p>
                        <p class="text-2xl font-bold">#{{ $question->id }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Dibuat</p>
                        <p class="text-lg font-bold">{{ $question->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-lg rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div>
                        <p class="text-sm opacity-80">Jawaban Masuk</p>
                        <p class="text-2xl font-bold">{{ $question->answers->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden form-card">
        
        <!-- Form Header -->
        <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-8 py-6">
            <h2 class="text-2xl font-bold text-white flex items-center">
                <svg class="h-7 w-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                Formulir Edit Soal
            </h2>
            <p class="text-yellow-100 text-sm mt-1">Update pertanyaan untuk meningkatkan kualitas quiz</p>
        </div>

        <!-- Form Body -->
        <form action="{{ route('questions.update', $question) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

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

            <!-- Teks Soal -->
            <div class="mb-8">
                <label for="question_text" class="block text-lg font-bold text-gray-800 mb-3">
                    <svg class="inline h-6 w-6 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Teks Soal Essay <span class="text-red-500">*</span>
                </label>
                
                <textarea name="question_text" 
                          id="question_text" 
                          rows="12"
                          required
                          autofocus
                          class="question-input w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-yellow-200 focus:border-yellow-500 transition duration-200 @error('question_text') border-red-500 @enderror text-gray-800 shadow-sm">{{ old('question_text', $question->question_text) }}</textarea>
                
                @error('question_text')
                    <p class="mt-3 text-sm text-red-600 flex items-center bg-red-50 p-2 rounded">
                        <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Character Counter -->
            <div class="mb-8 flex justify-between items-center text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                <span>Panjang karakter:</span>
                <span id="charCount" class="font-bold text-blue-600">{{ strlen($question->question_text) }}</span>
            </div>

            <!-- Warning Box -->
            <div class="mb-8 bg-yellow-50 border-l-4 border-yellow-500 p-5 rounded-lg">
                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm text-yellow-800">
                        <p class="font-bold mb-1">⚠️ Perhatian Penting!</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Sudah ada <strong>{{ $question->answers->count() }} jawaban</strong> dari siswa untuk soal ini</li>
                            <li>Mengubah soal <strong>TIDAK akan mempengaruhi</strong> jawaban yang sudah masuk</li>
                            <li>Siswa yang belum mengerjakan akan melihat soal yang sudah diupdate</li>
                            <li>Pastikan perubahan tidak mengubah makna soal secara drastis</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t-2 border-gray-100">
                <a href="{{ route('quiz.show', $question->quiz) }}" 
                   class="inline-flex items-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition duration-200 transform hover:scale-105">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Batal
                </a>
                <button type="submit" 
                        class="inline-flex items-center bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-bold py-3 px-8 rounded-xl shadow-xl transition duration-200 transform hover:scale-105">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Soal
                </button>
            </div>
        </form>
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