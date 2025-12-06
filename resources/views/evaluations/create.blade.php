<x-app-layout> 
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Evaluate Applicant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-2xl overflow-hidden p-8 transition-all duration-500">

                {{-- Applicant Info --}}
                <div class="border-b border-gray-300 dark:border-gray-700 pb-4 mb-6">
                    <h3 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ $applicant->full_name }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                        <strong>Position:</strong> {{ $applicant->position_applied ?? 'N/A' }}
                    </p>
                </div>

                @php
                    // Flags for evaluation
                    $canEvaluate = $applicant->status === 'approved'; // Must be approved first
                    $alreadyEvaluated = $applicant->evaluation ? true : false;
                @endphp

                @if(!$canEvaluate)
                    <div class="bg-yellow-100 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-100 p-4 rounded-2xl mb-6">
                        This applicant has not yet been approved by an admin. Evaluation is not allowed.
                    </div>
                @elseif($alreadyEvaluated)
                    <div class="bg-green-100 dark:bg-green-700 text-green-800 dark:text-green-100 p-4 rounded-2xl mb-6">
                        This applicant has already been evaluated. You cannot submit a new evaluation.
                    </div>
                @endif

                {{-- Evaluation Form --}}
                <form action="{{ route('evaluations.store', $applicant->id) }}" method="POST" id="evaluationForm" class="space-y-8">
                    @csrf

                    {{-- Scores --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-input-field name="education_score" label="Education (0–100)" type="number" required min="0" max="100"
                            :disabled="!$canEvaluate || $alreadyEvaluated" value="{{ old('education_score', $applicant->evaluation->education_score ?? '') }}" />
                        <x-input-field name="experience_score" label="Experience (0–100)" type="number" required min="0" max="100"
                            :disabled="!$canEvaluate || $alreadyEvaluated" value="{{ old('experience_score', $applicant->evaluation->experience_score ?? '') }}" />
                        <x-input-field name="skills_score" label="Skills (0–100)" type="number" required min="0" max="100"
                            :disabled="!$canEvaluate || $alreadyEvaluated" value="{{ old('skills_score', $applicant->evaluation->skills_score ?? '') }}" />
                        <x-input-field name="other_score" label="Other Score (Optional)" type="number" min="0" max="100"
                            :disabled="!$canEvaluate || $alreadyEvaluated" value="{{ old('other_score', $applicant->evaluation->other_score ?? '') }}" />
                    </div>

                    {{-- Comments --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Comments</label>
                        <textarea name="comments" rows="4"
                                  class="w-full rounded-2xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition-colors"
                                  placeholder="Enter evaluator feedback or notes..."
                                  @if(!$canEvaluate || $alreadyEvaluated) disabled @endif>{{ old('comments', $applicant->evaluation->comments ?? '') }}</textarea>
                        @error('comments')
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Weighted Total --}}
                    <div id="totalScoreContainer" class="mt-4 p-4 rounded-2xl flex justify-between items-center shadow-inner bg-gray-100 dark:bg-gray-700 transition-colors">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200">Weighted Total:</h4>
                        <span id="totalScore" class="text-3xl font-bold">{{ $applicant->evaluation->total_score ?? '0.00' }}</span>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-end gap-4 mt-8">
                        <a href="{{ route('applicants.show', $applicant->id) }}"
                           class="px-6 py-3 bg-gray-500 text-white rounded-2xl hover:bg-gray-600 transition-all duration-300 shadow-md">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 bg-[#0B6623] text-white rounded-2xl hover:bg-[#095017] transition-all duration-300 shadow-md"
                                @if(!$canEvaluate || $alreadyEvaluated) disabled @endif>
                            Submit Evaluation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Weighted Total Calculation & Color-Coding Script --}}
    <script>
        const weights = {
            education_score: 0.3,
            experience_score: 0.4,
            skills_score: 0.3,
            other_score: 1 // optional
        };

        const fields = ['education_score', 'experience_score', 'skills_score', 'other_score'];
        const totalScoreEl = document.getElementById('totalScore');
        const totalContainer = document.getElementById('totalScoreContainer');

        fields.forEach(id => {
            const el = document.getElementById(id);
            if(el) el.addEventListener('input', calculateTotal);
        });

        function calculateTotal() {
            let total = 0;
            fields.forEach(id => {
                const val = parseFloat(document.getElementById(id).value) || 0;
                total += (id === 'other_score') ? val : val * weights[id];
            });

            totalScoreEl.textContent = total.toFixed(2);

            // Dynamic color-coding
            totalContainer.classList.remove('bg-red-100','bg-yellow-100','bg-green-100','dark:bg-red-700','dark:bg-yellow-700','dark:bg-green-700');
            totalScoreEl.classList.remove('text-red-600','text-yellow-500','text-green-600');

            if(total < 60) {
                totalContainer.classList.add('bg-red-100','dark:bg-red-700');
                totalScoreEl.classList.add('text-red-600');
            } else if(total < 80) {
                totalContainer.classList.add('bg-yellow-100','dark:bg-yellow-700');
                totalScoreEl.classList.add('text-yellow-500');
            } else {
                totalContainer.classList.add('bg-green-100','dark:bg-green-700');
                totalScoreEl.classList.add('text-green-600');
            }
        }

        // Initialize total if already evaluated
        calculateTotal();
    </script>
</x-app-layout>
