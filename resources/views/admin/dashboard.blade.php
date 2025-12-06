<x-admin-layout :title="'Admin Dashboard'">

    <!-- TOAST NOTIFICATIONS -->
    <div id="toast-container" class="fixed top-5 right-5 space-y-3 z-50"></div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- MAIN CONTENT -->
        <section class="lg:col-span-2 flex flex-col gap-8">

            <!-- USER STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase">Total Users</h3>
                    <p class="mt-2 text-4xl font-bold" id="totalUsers">{{ $totalUsers }}</p>
                    <p class="text-gray-400 text-sm mt-1">All registered users</p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase">Admins</h3>
                    <p class="mt-2 text-4xl font-bold" id="adminCount">{{ $adminCount }}</p>
                    <p class="text-gray-400 text-sm mt-1">Full access admins</p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase">HR Employees</h3>
                    <p class="mt-2 text-4xl font-bold" id="hrCount">{{ $hrCount }}</p>
                    <p class="text-gray-400 text-sm mt-1">HR personnel</p>
                </div>
            </div>

            <!-- PENDING APPLICANTS -->
            <section class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-xl font-semibold text-gray-900 pb-3 border-b">Pending Applicants</h3>
                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="pendingApplicantsContainer">
                    @forelse($pendingApplicants as $applicant)
                        <article class="bg-gray-50 p-5 rounded-2xl shadow-sm hover:shadow-md transition" id="applicant-{{ $applicant->id }}">
                            <h4 class="font-semibold text-gray-800">{{ $applicant->full_name }}</h4>
                            <p class="text-gray-500 text-sm">{{ $applicant->email }}</p>
                            <div class="mt-4 flex gap-2">
                                <button class="action-btn flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl transition text-sm" data-id="{{ $applicant->id }}" data-action="approve">Approve</button>
                                <button class="action-btn flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl transition text-sm" data-id="{{ $applicant->id }}" data-action="reject">Reject</button>
                            </div>
                        </article>
                    @empty
                        <p class="text-gray-500 mt-4" id="noPendingApplicants">No pending applicants</p>
                    @endforelse
                </div>
            </section>

            <!-- USER LIST -->
            <section class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-xl font-semibold text-gray-900 pb-3 border-b">Employee List</h3>
                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="usersContainer">
                    @forelse($users as $user)
                        <article class="bg-gray-50 p-5 rounded-2xl shadow-sm hover:shadow-md transition" id="user-{{ $user->id }}">
                            <h4 class="font-semibold text-gray-800">{{ $user->name }}</h4>
                            <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                            <span class="inline-block mt-3 px-3 py-1 text-xs font-medium bg-gray-100 rounded-full text-gray-700">{{ $user->role }}</span>
                        </article>
                    @empty
                        <p class="text-gray-500 mt-4" id="noUsers">No users found</p>
                    @endforelse
                </div>
            </section>

        </section>

        <!-- RIGHT SIDEBAR -->
        <aside class="space-y-8">

            <!-- ADD USER -->
            <section class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 pb-3 border-b">Add User</h3>
                <form id="addUserForm" action="{{ url('/admin/users/add') }}" class="mt-5 flex flex-col gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Full Name" required class="rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#0B6623]">
                    <input type="email" name="email" placeholder="Email" required class="rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#0B6623]">
                    <input type="password" name="password" placeholder="Password" required class="rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#0B6623]">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required class="rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#0B6623]">
                    <select name="role" required class="rounded-xl border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-[#0B6623]">
                        <option value="" disabled selected>-- Select Role --</option>
                        <option value="admin">Admin</option>
                        <option value="hr">HR</option>
                        <option value="evaluator">Evaluator</option>
                        <option value="employee">Employee</option>
                    </select>
                    <button type="submit" class="w-full bg-[#0B6623] hover:bg-[#0A5A20] text-white py-2 rounded-xl transition">Add User</button>
                </form>
            </section>

            <!-- ASSIGN ROLE -->
            <section class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 pb-3 border-b">Change Role</h3>
                <form id="assignForm" class="mt-5 flex flex-col gap-4">
                    @csrf
                    <select name="user_id" id="assignUserSelect" class="rounded-xl border border-gray-300 px-4 py-2">
                        <option value="" disabled selected>-- Select User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                        @endforeach
                    </select>
                    <select name="role" class="rounded-xl border border-gray-300 px-4 py-2">
                        <option value="" disabled selected>-- Select Role --</option>
                        <option value="admin">Admin</option>
                        <option value="hr">HR</option>
                        <option value="evaluator">Evaluator</option>
                        <option value="employee">Employee</option>
                    </select>
                    <button type="submit" class="w-full bg-[#0B6623] hover:bg-[#0A5A20] text-white py-2 rounded-xl transition">Assign Role</button>
                </form>
            </section>

            <!-- REMOVE USER -->
            <section class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 pb-3 border-b">Remove User</h3>
                <form id="removeForm" class="mt-5 flex flex-col gap-4">
                    @csrf
                    @method('DELETE')
                    <select name="user_id" id="removeUserSelect" class="rounded-xl border border-gray-300 px-4 py-2">
                        <option value="" disabled selected>-- Select User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl transition">Remove</button>
                </form>
            </section>

        </aside>

    </div>

    <!-- PROFESSIONAL AJAX & DYNAMIC UPDATES -->
    <script>
        const toastContainer = document.getElementById('toast-container');

        function createToast(message, type='success') {
            const colors = { success:'bg-green-500 text-white', error:'bg-red-500 text-white' };
            const toast = document.createElement('div');
            toast.className = `${colors[type]} px-5 py-3 rounded-lg shadow-lg flex justify-between items-center animate-slideIn`;
            toast.innerHTML = `<span>${message}</span><button class="ml-4 font-bold">&times;</button>`;
            toast.querySelector('button').addEventListener('click', () => toast.remove());
            toastContainer.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('animate-slideOut');
                toast.addEventListener('animationend', () => toast.remove());
            }, 5000);
        }

        async function ajaxPost(url, data={}) {
            const token = document.querySelector('input[name="_token"]').value;
            const res = await fetch(url, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': token, 'Accept':'application/json','Content-Type':'application/json'},
                body: JSON.stringify(data)
            });
            return res.json().then(d => ({ok: res.ok, data: d}));
        }

        function updateCounters() {
            const total = document.querySelectorAll('#usersContainer article').length;
            const admins = Array.from(document.querySelectorAll('#usersContainer article span'))
                .filter(el => el.textContent==='admin').length;
            const hr = Array.from(document.querySelectorAll('#usersContainer article span'))
                .filter(el => el.textContent==='hr').length;
            document.getElementById('totalUsers').textContent = total;
            document.getElementById('adminCount').textContent = admins;
            document.getElementById('hrCount').textContent = hr;
        }

        // Approve/Reject Applicants
        document.getElementById('pendingApplicantsContainer')?.addEventListener('click', async e => {
            if(e.target.matches('.action-btn')) {
                const id = e.target.dataset.id;
                const action = e.target.dataset.action;
                const { ok, data } = await ajaxPost(`/admin/applicants/${id}/${action}`);
                createToast(ok ? data.message : data.message || 'Failed', ok ? 'success' : 'error');
                if(ok){
                    document.getElementById(`applicant-${id}`)?.remove();
                    if(document.querySelectorAll('#pendingApplicantsContainer article').length===0)
                        document.getElementById('pendingApplicantsContainer').innerHTML='<p class="text-gray-500 mt-4">No pending applicants</p>';
                }
            }
        });

        // Add User
        document.getElementById('addUserForm')?.addEventListener('submit', async e => {
            e.preventDefault();
            const form = e.target;
            const data = Object.fromEntries(new FormData(form).entries());
            const {ok, data: res} = await ajaxPost(form.action,data);
            createToast(ok ? res.message : res.message || 'Failed', ok ? 'success' : 'error');
            if(ok){
                form.reset();
                const userContainer = document.getElementById('usersContainer');
                const userEl = document.createElement('article');
                userEl.id = `user-${res.user.id}`;
                userEl.className='bg-gray-50 p-5 rounded-2xl shadow-sm hover:shadow-md transition';
                userEl.innerHTML=`<h4 class="font-semibold text-gray-800">${res.user.name}</h4>
                                  <p class="text-gray-500 text-sm">${res.user.email}</p>
                                  <span class="inline-block mt-3 px-3 py-1 text-xs font-medium bg-gray-100 rounded-full text-gray-700">${res.user.role}</span>`;
                userContainer.appendChild(userEl);

                // Update selects
                const removeSelect = document.getElementById('removeUserSelect');
                const assignSelect = document.getElementById('assignUserSelect');
                [removeSelect, assignSelect].forEach(sel => {
                    const option = document.createElement('option');
                    option.value = res.user.id;
                    option.textContent = `${res.user.name} (${res.user.role})`;
                    sel.appendChild(option);
                });

                updateCounters();
            }
        });

        // Assign Role
        document.getElementById('assignForm')?.addEventListener('submit', async e => {
            e.preventDefault();
            const form = e.target;
            const data = Object.fromEntries(new FormData(form).entries());

            // Use Laravel's route helper for dynamic URLs with admin prefix
            const assignRoute = `{{ route('admin.users.assign-role', ':id') }}`.replace(':id', data.user_id);

            const { ok, data: res } = await ajaxPost(assignRoute, data);

            createToast(ok ? res.message : res.message || 'Failed', ok ? 'success' : 'error');

            if (ok) {
                const userEl = document.getElementById(`user-${data.user_id}`);
                if (userEl) {
                    userEl.querySelector('span').textContent = data.role;
                }

                // Update select options
                ['removeUserSelect', 'assignUserSelect'].forEach(id => {
                    const sel = document.getElementById(id);
                    [...sel.options].forEach(opt => {
                        if (opt.value == data.user_id) {
                            opt.textContent = `${userEl.querySelector('h4').textContent} (${data.role})`;
                        }
                    });
                });

                updateCounters();
            }
        });

        // Remove User
        document.getElementById('removeForm')?.addEventListener('submit', async e=>{
            e.preventDefault();
            const user_id = e.target.user_id.value;

            // Use Laravel's route helper for dynamic URLs with admin prefix
            const removeRoute = `{{ route('admin.users.remove', ':id') }}`.replace(':id', user_id);

            const {ok, data: res} = await fetch(removeRoute, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
            }).then(r => r.json());
            createToast(ok ? res.message : res.message || 'Failed', ok ? 'success' : 'error');
            if(ok){
                document.getElementById(`user-${user_id}`)?.remove();
                ['removeUserSelect','assignUserSelect'].forEach(id=>{
                    const sel = document.getElementById(id);
                    [...sel.options].forEach(opt=>{ if(opt.value==user_id) opt.remove(); });
                });
                updateCounters();
            }
        });
    </script>

    <style>
        @keyframes slideIn{0%{transform:translateX(100%);opacity:0}100%{transform:translateX(0);opacity:1}}
        @keyframes slideOut{0%{transform:translateX(0);opacity:1}100%{transform:translateX(100%);opacity:0}}
        .animate-slideIn{animation:slideIn 0.3s ease-out forwards;}
        .animate-slideOut{animation:slideOut 0.3s ease-in forwards;}
    </style>

</x-admin-layout>
