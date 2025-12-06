<x-app-layout :title="'AESS'">

<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

    @php
        $totalApplicantsCount = $total ?? 0;
        $underReviewCount = $underReview ?? 0;
        $approvedCount = $approved ?? 0;
        $rejectedCount = $rejected ?? 0;

        $topApplicants = $topApplicants->sortByDesc('total_score')->take(5);
        $evaluatedCount = ($topApplicants->count() + $otherApplicants->count());

        $previousTotal = $previousTotal ?? $totalApplicantsCount;
        $previousUnderReview = $previousUnderReview ?? $underReviewCount;

        $totalChangePercent = $previousTotal > 0
            ? round((($totalApplicantsCount - $previousTotal) / $previousTotal) * 100, 1)
            : 0;

        $underReviewChangePercent = $previousUnderReview > 0
            ? round((($underReviewCount - $previousUnderReview) / $previousUnderReview) * 100, 1)
            : 0;

        $statusColors = [
            'approved' => 'bg-green-100 text-green-700 animate-pulse',
            'under review' => 'bg-yellow-100 text-yellow-700 animate-pulse',
            'rejected' => 'bg-red-100 text-red-700'
        ];

        $lowestScore = $otherApplicants->min('total_score');
    @endphp

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Total Applicants -->
        <div class="bg-white rounded-3xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition transform hover:scale-105 flex items-center gap-4">
            <div class="p-4 bg-green-100 rounded-full flex items-center justify-center">
                <i data-feather="users" class="w-6 h-6 text-green-700"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-xs font-semibold text-gray-500 uppercase">Total Applicants</h3>
                <p class="mt-2 text-4xl font-bold text-green-700" id="totalApplicants">{{ $totalApplicantsCount }}</p>
                <p class="text-xs text-gray-400 mt-1">
                    @if($totalChangePercent > 0)
                        ↑ {{ $totalChangePercent }}% increase from last month
                    @elseif($totalChangePercent < 0)
                        ↓ {{ abs($totalChangePercent) }}% decrease from last month
                    @else
                        No change from last month
                    @endif
                </p>
            </div>
        </div>

        <!-- Pending / Under Review -->
        <div class="bg-white rounded-3xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition transform hover:scale-105 flex items-center gap-4">
            <div class="p-4 bg-yellow-100 rounded-full flex items-center justify-center">
                <i data-feather="clock" class="w-6 h-6 text-yellow-700"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-xs font-semibold text-gray-500 uppercase">Pending / Under Review</h3>
                <p class="mt-2 text-4xl font-bold text-yellow-700" id="underReview">{{ $underReviewCount }}</p>
                <p class="text-xs text-gray-400 mt-1">
                    @if($underReviewChangePercent > 0)
                        ↑ {{ $underReviewChangePercent }}% increase from last month
                    @elseif($underReviewChangePercent < 0)
                        ↓ {{ abs($underReviewChangePercent) }}% decrease from last month
                    @else
                        No change from last month
                    @endif
                </p>
            </div>
        </div>

        <!-- Top Applicants -->
        <div class="bg-white rounded-3xl shadow-md p-6 border border-gray-100 hover:shadow-xl transition transform hover:scale-105 flex items-center gap-4">
            <div class="p-4 bg-blue-100 rounded-full flex items-center justify-center">
                <i data-feather="award" class="w-6 h-6 text-blue-700"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-xs font-semibold text-gray-500 uppercase">Top Applicants</h3>
                <p class="mt-2 text-4xl font-bold text-blue-700">{{ $evaluatedCount }}</p>
                <p class="text-xs text-gray-400 mt-1">Evaluated applicants with scores</p>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <section class="bg-white rounded-3xl shadow-md p-6 border border-gray-100">
        <h3 class="text-xl font-semibold text-gray-900 pb-3 border-b mb-4">Application Status Overview</h3>
        <div class="relative w-full" style="height:250px;">
            <canvas id="statusChart" class="w-full h-full"></canvas>
        </div>
    </section>

    <!-- Top 5 Evaluated Applicants -->
    <section class="bg-white rounded-3xl shadow-md p-6 border border-gray-100 overflow-x-auto">
        <h3 class="text-xl font-semibold text-gray-900 pb-3 border-b mb-6">Top 5 Applicants</h3>

        @if($topApplicants->count())
            <table class="min-w-full divide-y divide-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-50">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($topApplicants as $index => $applicant)
                    <tr class="hover:bg-gray-50 transition-all duration-200">
                        <td>{{ $index + 1 }}</td>
                        <td class="font-medium text-gray-800">{{ $applicant->full_name }}</td>
                        <td class="font-semibold text-gray-800">{{ $applicant->total_score }}</td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[strtolower($applicant->status)] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($applicant->status) }}
                            </span>
                        </td>
                        <td class="text-right flex justify-end gap-2">
                            <a href="{{ route('evaluations.create', ['applicant'=>$applicant->id]) }}" class="px-3 py-1 bg-[#0B6623] text-white rounded-xl hover:bg-[#0A5A20] shadow-sm transition text-sm">Evaluate</a>
                            <a href="{{ route('applicants.show', ['applicant'=>$applicant->id]) }}" class="px-3 py-1 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-sm transition text-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No evaluated applicants yet.</p>
        @endif
    </section>

    <!-- Other Applicants -->
    <section class="bg-white rounded-3xl shadow-md p-6 border border-gray-100 overflow-x-auto mt-10">
        <h3 class="text-xl font-semibold text-gray-900 pb-3 border-b mb-6">Other Applicants</h3>

        @if($otherApplicants->count())
            <table class="min-w-full divide-y divide-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-50">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($otherApplicants as $index => $applicant)
                    <tr class="hover:bg-gray-50 transition-all duration-200 {{ ($applicant->total_score === $lowestScore) ? 'bg-red-50' : '' }}">
                        <td>{{ $index + 6 }}</td>
                        <td class="font-medium text-gray-800">{{ $applicant->full_name }}</td>
                        <td class="font-semibold text-gray-800">
                            {{ $applicant->total_score }}
                            @if($applicant->total_score === $lowestScore)
                                <span class="ml-2 px-2 py-0.5 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Lowest Score</span>
                            @endif
                        </td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[strtolower($applicant->status)] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($applicant->status) }}
                            </span>
                        </td>
                        <td class="text-right flex justify-end gap-2">
                            <a href="{{ route('evaluations.create', ['applicant'=>$applicant->id]) }}" class="px-3 py-1 bg-[#0B6623] text-white rounded-xl hover:bg-[#0A5A20] shadow-sm transition text-sm">Evaluate</a>
                            <a href="{{ route('applicants.show', ['applicant'=>$applicant->id]) }}" class="px-3 py-1 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-sm transition text-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No other evaluated applicants yet.</p>
        @endif
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
feather.replace();

// Status Chart
const ctx = document.getElementById('statusChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Under Review', 'Rejected'],
        datasets: [{
            data: [{{ $approvedCount }}, {{ $underReviewCount }}, {{ $rejectedCount }}],
            backgroundColor: ['#34D399', '#FACC15', '#F87171']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Count-up animation
function animateValue(id, start, end, duration) {
    let obj = document.getElementById(id);
    if(!obj) return;
    let range = end - start;
    if(range === 0) return;
    let current = start;
    let increment = end > start ? 1 : -1;
    let stepTime = Math.abs(Math.floor(duration / range));
    let timer = setInterval(function() {
        current += increment;
        obj.innerText = current;
        if (current == end) clearInterval(timer);
    }, stepTime);
}

animateValue('totalApplicants', 0, {{ $totalApplicantsCount }}, 1000);
animateValue('underReview', 0, {{ $underReviewCount }}, 1000);
</script>

</x-app-layout>
