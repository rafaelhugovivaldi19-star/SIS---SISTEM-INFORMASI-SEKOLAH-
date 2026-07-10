<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Nilai Akademik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Formulir Input Nilai</h3>
                    <a href="{{ route('grades.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">← Kembali</a>
                </div>

                <form action="{{ route('grades.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa</label>
                        <select name="student_id" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md text-sm">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->class_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Guru / Mata Pelajaran</label>
                        <select name="teacher_id" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md text-sm">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }} - [{{ $teacher->subject }}]</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Tugas</label>
                            <input type="number" name="assignment_score" min="0" max="100" class="w-full border-gray-300 focus:border-blue-500 rounded-md text-sm" placeholder="0-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai UTS</label>
                            <input type="number" name="uts_score" min="0" max="100" class="w-full border-gray-300 focus:border-blue-500 rounded-md text-sm" placeholder="0-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai UAS</label>
                            <input type="number" name="uas_score" min="0" max="100" class="w-full border-gray-300 focus:border-blue-500 rounded-md text-sm" placeholder="0-100">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded text-sm transition">
                            Simpan Nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>