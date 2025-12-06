<x-app-layout :title="'AESS'">
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#0B6623] tracking-wide">Applicants to Evaluate</h2>
    </x-slot>

    <div class="p-6 bg-gray-50 min-h-screen">

        @if($applicants->isEmpty())
            <p class="text-gray-600 text-lg text-center py-10">There are no applicants to evaluate.</p>
        @else
            <div class="overflow-x-auto shadow-lg rounded-2xl bg-white border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 rounded-2xl">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-gray-700 font-semibold uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-gray-700 font-semibold uppercase tracking-wider">Position</th>
                            <th class="px-6 py-3 text-right text-gray-700 font-semibold uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($applicants as $applicant)
                            <tr class="hover:bg-green-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $applicant->first_name }} {{ $applicant->last_name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $applicant->position_applied ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('evaluations.create', $applicant->id) }}"
                                       class="inline-block px-5 py-2 bg-[#0B6623] text-white rounded-lg shadow hover:bg-[#095117] transition font-medium">
                                        Evaluate
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-app-layout>
