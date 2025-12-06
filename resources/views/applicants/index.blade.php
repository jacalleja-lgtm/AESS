<x-app-layout title="AESS">

    <!-- PAGE HEADER -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4 max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-extrabold text-[#0B6623] drop-shadow-sm">Applicant Management</h2>
        <a href="{{ route('applicants.create') }}"
           class="inline-flex items-center gap-2 px-6 py-2 bg-[#0B6623] text-white rounded-3xl font-semibold shadow-lg hover:bg-green-700 transition-all duration-200">
            <span class="text-lg">+</span> Add Applicant
        </a>
    </div>

    <!-- FLASH MESSAGES -->
    @foreach (['success' => 'green', 'error' => 'red'] as $msg => $color)
        @if(session($msg))
            <div class="mb-6 max-w-3xl mx-auto px-6 py-3 rounded-2xl bg-{{ $color }}-100 border border-{{ $color }}-300 text-{{ $color }}-800 font-semibold flex items-center gap-2 shadow-md">
                <svg class="w-5 h-5 text-{{ $color }}-700" fill="currentColor" viewBox="0 0 20 20">
                    @if($msg==='success')
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    @else
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9V7h2v2h-2zm0 2h2v4h-2v-4z" clip-rule="evenodd"/>
                    @endif
                </svg>
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    <!-- FILTERS -->
    <form method="GET" action="{{ route('applicants.index') }}"
          class="mb-8 bg-white bg-opacity-80 backdrop-blur-xl shadow-lg rounded-3xl p-6 flex flex-col md:flex-row gap-4 items-start md:items-end max-w-7xl mx-auto">

        <div class="flex-1">
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Search</label>
            <input type="text" name="q" value="{{ request('q') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition"
                   placeholder="Search applicants...">
        </div>

        <div class="w-full sm:w-1/4">
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Status</label>
            <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition">
                <option value="">All Statuses</option>
                <option value="applied" {{ request('status')=='applied' ? 'selected' : '' }}>Applied</option>
                <option value="interviewed" {{ request('status')=='interviewed' ? 'selected' : '' }}>Interviewed</option>
                <option value="hired" {{ request('status')=='hired' ? 'selected' : '' }}>Hired</option>
                <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <div class="w-full sm:w-1/4">
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Position</label>
            <select name="position"
                    class="w-full px-4 py-2 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition">
                <option value="">All Positions</option>
                @foreach($positions as $position)
                    <option value="{{ $position }}" {{ request('position')==$position ? 'selected' : '' }}>{{ $position }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                class="px-6 py-2 mt-2 md:mt-0 bg-[#0B6623] text-white rounded-3xl shadow-lg hover:bg-green-700 transition">
            Filter
        </button>
    </form>

    <!-- APPLICANTS TABLE -->
    <div class="max-w-7xl mx-auto bg-white bg-opacity-80 backdrop-blur-xl rounded-3xl shadow-lg overflow-hidden">
        <div class="p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-700">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-700">Position</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-700">Total Score</th>
                        <th class="px-6 py-3 text-right text-xs font-bold uppercase text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($applicants as $applicant)
                        <tr class="hover:bg-green-50 transition-all">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $applicant->full_name }}</td>
                            <td class="px-6 py-4 text-gray-800">{{ $applicant->position_applied ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    @if($applicant->status==='hired') bg-green-200 text-green-900
                                    @elseif($applicant->status==='rejected') bg-red-200 text-red-900
                                    @elseif($applicant->status==='interviewed') bg-blue-200 text-blue-900
                                    @else bg-gray-200 text-gray-800 @endif">
                                    {{ ucfirst($applicant->status ?? 'Pending') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold
                                @if($applicant->total_score >= 80) text-green-700
                                @elseif($applicant->total_score >= 50) text-yellow-600
                                @else text-red-600 @endif">
                                {{ $applicant->total_score ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 flex justify-end gap-2">
                                <a href="{{ route('applicants.show', $applicant) }}"
                                   class="px-3 py-1 text-xs bg-blue-600 text-white rounded-2xl hover:bg-blue-500 transition shadow-sm">View</a>
                                <a href="{{ route('applicants.edit', $applicant) }}"
                                   class="px-3 py-1 text-xs bg-yellow-500 text-white rounded-2xl hover:bg-yellow-400 transition shadow-sm">Edit</a>
                                <form action="{{ route('applicants.destroy', $applicant) }}" method="POST" onsubmit="return confirm('Delete this applicant?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs bg-red-600 text-white rounded-2xl hover:bg-red-500 transition shadow-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No applicants found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- PAGINATION -->
            <div class="mt-6 flex justify-center">
                {{ $applicants->links() }}
            </div>
        </div>
    </div>

</x-app-layout>
