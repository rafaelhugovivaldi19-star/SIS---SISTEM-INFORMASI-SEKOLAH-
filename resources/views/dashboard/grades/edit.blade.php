<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Nilai Akademik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Ubah Data Nilai</h3>
                    <a href="{{ route('grades.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">← Kembali</a>
                </div>

                <form action="{{ route('grades.update', $grade->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Siswa</label>
                        <select name="student_id" class="w-full border-gray-300 bg-gray-100 rounded-md text-sm">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $grade->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Guru / Mata Pelajaran</label>
                        <select name="teacher_id" class="w-full border-gray-300 bg-gray-100 rounded-md text-sm">
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ $grade->teacher_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} - [{{ $teacher->subject }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Tugas</label>
                            <input type="number" name="assignment_score" value="{{ $grade->assignment_score }}" min="0" max="100" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai UTS</label>
                            <input type="number" name="uts_score" value="{{ $grade->uts_score }}" min="0" max="100" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai UAS</label>
                            <input type="number" name="uas_score" value="{{ $grade->uas_score }}" min="0" max="100" class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded text-sm transition">
                            Update Nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>