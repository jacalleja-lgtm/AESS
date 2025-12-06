<x-app-layout title="AESS">

    <!-- PAGE HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <h1 class="text-3xl font-extrabold text-[#0B6623] drop-shadow-sm">
            Applicant Rankings
        </h1>

        <div class="flex flex-wrap gap-2 justify-center md:justify-end">
            <a href="{{ route('reports.export.csv') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500 shadow transition">
                Export CSV
            </a>
            <a href="{{ route('reports.export.pdf') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-500 shadow transition">
                Export PDF
            </a>
            <a href="{{ route('reports.export.excel') }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm font-semibold hover:bg-yellow-500 shadow transition">
                Export Excel
            </a>
            <a href="#" onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-500 shadow transition">
                Print
            </a>
        </div>
    </div>

    <!-- FILTER FORM -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-8">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-medium mb-1">Position</label>
                <select name="position" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition">
                    <option value="">All Positions</option>
                    @foreach($positions as $position)
                        <option value="{{ $position }}" {{ request('position')==$position ? 'selected' : '' }}>{{ $position }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-medium mb-1">Department</label>
                <select name="department" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department }}" {{ request('department')==$department ? 'selected' : '' }}>{{ $department }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-medium mb-1">Start Date</label>
                <input type="date" name="period_start" value="{{ request('period_start') }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition" />
            </div>

            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-medium mb-1">End Date</label>
                <input type="date" name="period_end" value="{{ request('period_end') }}" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623] transition" />
            </div>

            <div class="flex justify-start lg:justify-end">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-500 transition font-semibold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow mb-8 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">Position</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 dark:text-gray-200">Total Score</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($paginatedApplicants as $index => $applicant)
                    @if($applicant->status === 'approved')
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4 text-sm">{{ $paginatedApplicants->firstItem() + $index }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $applicant->full_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $applicant->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $applicant->position_applied }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $applicant->department }}</td>
                        <td class="px-6 py-4 text-sm font-semibold
                            {{ $applicant->total_score >= 80 ? 'text-green-700 dark:text-green-400' : ($applicant->total_score >= 50 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400') }}">
                            {{ $applicant->total_score }}
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">No applicants found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center mb-8">
        {{ $paginatedApplicants->appends(request()->query())->links() }}
    </div>

    <!-- CHART CARD -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">Applicant Scores Chart</h2>
        <canvas id="rankChart" class="w-full h-96 cursor-pointer"></canvas>
    </div>

    <!-- DRAGGABLE MODAL -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
        <div id="modalContent" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-96 p-6 relative cursor-move transition-transform transform scale-0">
            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:hover:text-gray-200 text-2xl">&times;</button>
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-100" id="modalName"></h3>
            <p class="text-gray-700 dark:text-gray-300 mb-2"><strong>Email:</strong> <span id="modalEmail"></span></p>
            <p class="text-gray-700 dark:text-gray-300 mb-2"><strong>Position:</strong> <span id="modalPosition"></span></p>
            <p class="text-gray-700 dark:text-gray-300 mb-2"><strong>Department:</strong> <span id="modalDepartment"></span></p>
            <p class="text-gray-700 dark:text-gray-300 mb-2"><strong>Total Score:</strong> <span id="modalScore"></span></p>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const applicants = @json($chartApplicants); // already filtered in controller

        const ctx = document.getElementById('rankChart').getContext('2d');
        const labels = applicants.map(a => a.full_name);
        const scores = applicants.map(a => a.total_score);
        const colors = scores.map(s => s >= 80 ? 'rgba(34,197,94,0.8)' : s >= 50 ? 'rgba(250,204,21,0.8)' : 'rgba(239,68,68,0.8)');

        const chart = new Chart(ctx, {
            type: 'bar',
            data: { labels, datasets: [{ label:'Total Score', data: scores, backgroundColor: colors, borderRadius:12, maxBarThickness:35 }] },
            options: {
                indexAxis:'y',
                responsive:true,
                plugins:{
                    tooltip:{
                        backgroundColor:'#0B6623', titleColor:'#fff', bodyColor:'#fff',
                        titleFont:{weight:'bold', size:14}, bodyFont:{size:13},
                        callbacks: {
                            label: function(context) {
                                const rank = context.dataIndex + 1;
                                return `Rank ${rank}: ${context.raw}`;
                            }
                        }
                    },
                    legend:{display:false}
                },
                onClick:(evt, elements)=>{
                    if(elements.length>0){
                        const index=elements[0].index;
                        const applicant=applicants[index];
                        document.getElementById('modalName').innerText=applicant.full_name;
                        document.getElementById('modalEmail').innerText=applicant.email;
                        document.getElementById('modalPosition').innerText=applicant.position_applied;
                        document.getElementById('modalDepartment').innerText=applicant.department;
                        document.getElementById('modalScore').innerText=applicant.total_score;

                        const modal=document.getElementById('modal');
                        const modalContent=document.getElementById('modalContent');
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        setTimeout(()=>modalContent.classList.add('scale-100'),50);
                    }
                },
                scales:{x:{beginAtZero:true, grid:{color:'rgba(0,0,0,0.05)'}},y:{grid:{color:'rgba(0,0,0,0.05)'}}}
            }
        });

        // Modal functions
        function closeModal(){
            const modal=document.getElementById('modal');
            const modalContent=document.getElementById('modalContent');
            modalContent.classList.remove('scale-100');
            setTimeout(()=>modal.classList.add('hidden'),200);
        }

        // Drag functionality
        const modalContent=document.getElementById('modalContent');
        let isDragging=false, startX=0, startY=0, origX=0, origY=0;

        modalContent.addEventListener('mousedown', e=>{
            isDragging=true;
            startX=e.clientX; startY=e.clientY;
            const rect=modalContent.getBoundingClientRect();
            origX=rect.left; origY=rect.top;
            modalContent.style.position='absolute';
            modalContent.style.margin=0;
        });

        window.addEventListener('mousemove', e=>{
            if(isDragging){
                const dx=e.clientX-startX;
                const dy=e.clientY-startY;
                modalContent.style.left=`${origX+dx}px`;
                modalContent.style.top=`${origY+dy}px`;
            }
        });

        window.addEventListener('mouseup', ()=>{isDragging=false;});
    </script>

</x-app-layout>
