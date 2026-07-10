<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nilai Akademik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Nilai Akademik Siswa/i SIS - [ SISTEM INFORMASI SEKOLAL    ]</h3>
                    <a href="{{ route('grades.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm inline-block">
                        + Input Nilai Baru
                    </a>
                </div>

                @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded text-sm font-medium">
                    {{ session('success') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Nama Siswa (Kelas)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Guru / Mapel</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tugas</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-b">UTS</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-b">UAS</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Predikat</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($grades as $index => $grade)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm border-b">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm border-b">
                                    <div class="font-medium text-gray-900">{{ $grade->student->name ?? 'Siswa Terhapus' }}</div>
                                    <div class="text-xs text-gray-500">{{ $grade->student->class_name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm border-b">
                                    <div class="font-medium text-gray-900">{{ $grade->teacher->name ?? 'Guru Terhapus' }}</div>
                                    <div class="text-xs text-blue-600">{{ $grade->teacher->subject ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center border-b">{{ $grade->assignment_score }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center border-b">{{ $grade->uts_score }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center border-b">{{ $grade->uas_score }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center border-b font-bold text-lg text-blue-600">
                                    {{ $grade->grade_letter }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center border-b flex justify-center space-x-2 mt-2">
                                    <a href="{{ route('grades.edit', $grade->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-xs transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" onsubmit="return confirm('Hapus data nilai ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs transition">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>