<x-app-layout>
    <!-- CLEAN NEW HEADER -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-200">
                Applicant Details
            </h1>

            <a href="{{ route('evaluations.create', $applicant->id) }}"
               class="inline-flex items-center px-5 py-2.5 bg-[#0B6623] text-white rounded-xl font-medium text-sm shadow-sm
                      hover:bg-green-700 transition">
                <i data-feather="file-plus" class="w-4 h-4 mr-2"></i>
                Evaluate Applicant
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6">

                <!-- Applicant Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- LEFT INFO -->
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 dark:text-gray-200 mb-2">
                            {{ $applicant->full_name }}
                        </h3>

                        <div class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                            <p><strong>Email:</strong> {{ $applicant->email }}</p>
                            <p><strong>Phone:</strong> {{ $applicant->phone ?? 'N/A' }}</p>
                            <p><strong>Department:</strong> {{ $applicant->department ?? 'N/A' }}</p>
                            <p><strong>Position Applied:</strong> {{ $applicant->position_applied ?? 'N/A' }}</p>

                            <p>
                                <strong>Status:</strong>
                                @php
                                    $status = $applicant->status ?? 'pending';
                                    $colors = [
                                        'pending'   => 'bg-gray-200 text-gray-700',
                                        'approved'  => 'bg-green-100 text-green-800',
                                        'rejected'  => 'bg-red-100 text-red-800',
                                        'hired'     => 'bg-blue-100 text-blue-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-300' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- RIGHT INFO -->
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                        <p>
                            <strong>Total Evaluation Score:</strong>
                            <span class="font-bold text-[#0B6623] ml-1">
                                {{ $applicant->total_score ?? 'Not evaluated yet' }}
                            </span>
                        </p>

                        @if($applicant->resume_path && Storage::disk('public')->exists($applicant->resume_path))
                            <p class="mt-3">
                                <strong>Resume:</strong>
                                <a href="{{ asset('storage/' . $applicant->resume_path) }}"
                                   target="_blank"
                                   class="text-blue-600 font-medium hover:underline">
                                   View Resume
                                </a>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Notes -->
                @if($applicant->notes)
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-200">Notes</h4>
                        <div class="mt-2 p-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg">
                            {{ $applicant->notes }}
                        </div>
                    </div>
                @endif

                <!-- Evaluations -->
                <div class="mt-10">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-3">Evaluations</h4>

                    @if($applicant->evaluations && $applicant->evaluations->count() > 0)
                        <div class="overflow-x-auto border rounded-xl">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-200 font-semibold">Evaluator</th>
                                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-200 font-semibold">Score</th>
                                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-200 font-semibold">Comments</th>
                                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-200 font-semibold">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                    @foreach($applicant->evaluations as $eval)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="px-4 py-3">{{ $eval->evaluator->name ?? 'N/A' }}</td>
                                            <td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-100">{{ $eval->score }}</td>
                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $eval->comments ?? '—' }}</td>
                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $eval->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-600 dark:text-gray-300">No evaluations yet.</p>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="mt-10 flex justify-end gap-3">
                    <a href="{{ route('applicants.index') }}"
                       class="px-5 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                       Back to Applicants
                    </a>

                    <a href="{{ route('evaluations.create', $applicant->id) }}"
                       class="px-5 py-2 bg-[#0B6623] text-white rounded-lg hover:bg-green-700 transition">
                       Evaluate Applicant
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script> feather.replace(); </script>
</x-app-layout>
