<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Applicant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-2xl overflow-hidden transition-all duration-500">
                <div class="p-10 space-y-10">

                    {{-- Applicant Form --}}
                    <form method="POST" action="{{ route('applicants.store') }}" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- First Name --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">First Name</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('first_name') border-red-500 @enderror"
                                       placeholder="Enter first name">
                                @error('first_name')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Last Name --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Last Name</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('last_name') border-red-500 @enderror"
                                       placeholder="Enter last name">
                                @error('last_name')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                       placeholder="Enter email">
                                @error('email')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}"
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('phone') border-red-500 @enderror"
                                       placeholder="Enter phone number">
                                @error('phone')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Department --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Department</label>
                                <input type="text" name="department" value="{{ old('department') }}"
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('department') border-red-500 @enderror"
                                       placeholder="Enter department">
                                @error('department')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Position Applied --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Position Applied</label>
                                <input type="text" name="position_applied" value="{{ old('position_applied') }}"
                                       class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('position_applied') border-red-500 @enderror"
                                       placeholder="Enter position">
                                @error('position_applied')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Notes</label>
                                <textarea name="notes" rows="4"
                                          class="mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-4 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 placeholder-gray-400 @error('notes') border-red-500 @enderror"
                                          placeholder="Additional notes">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Resume Upload --}}
                            <div class="md:col-span-2">
                                <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Resume (PDF, DOC, DOCX)</label>
                                <div id="drop-zone" 
                                     class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 p-6 text-center cursor-pointer transition-all hover:bg-gray-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    <p class="text-gray-500 dark:text-gray-300 font-medium mb-1">Drag & Drop your resume or click to browse</p>
                                    <p class="text-gray-400 text-sm">Accepted formats: PDF, DOC, DOCX | Max size: 5MB</p>
                                    <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" class="hidden" />
                                </div>

                                {{-- File Preview Container --}}
                                <div id="file-preview" class="mt-4 flex flex-col gap-3 text-gray-700 dark:text-gray-200"></div>

                                @error('resume')
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        {{-- Form Buttons --}}
                        <div class="flex justify-end gap-4 mt-6">
                            <a href="{{ route('applicants.index') }}" class="px-6 py-3 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition">Cancel</a>
                            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-500 transition">Save Applicant</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- File Upload + Live Validation Script --}}
    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('resume');
        const filePreview = document.getElementById('file-preview');

        const fileIcons = {
            'pdf': '<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zM6 4h7v5h5v11H6V4zm8 0v5h5l-5-5z"/></svg>',
            'doc': '<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zM6 4h7v5h5v11H6V4zm8 0v5h5l-5-5z"/></svg>'
        };

        const maxSize = 5 * 1024 * 1024; // 5MB

        function renderFile(file) {
            const ext = file.name.split('.').pop().toLowerCase();

            // Validate file type
            const allowedTypes = ['pdf', 'doc', 'docx'];
            if (!allowedTypes.includes(ext)) {
                alert('Invalid file type! Only PDF, DOC, DOCX allowed.');
                fileInput.value = '';
                return;
            }

            // Validate file size
            if (file.size > maxSize) {
                alert('File is too large! Maximum size is 5MB.');
                fileInput.value = '';
                return;
            }

            if (ext === 'pdf') {
                const reader = new FileReader();
                reader.onload = function(e) {
                    filePreview.innerHTML = `
                        <div class="flex flex-col gap-2">
                            <iframe src="${e.target.result}" class="w-full h-64 border rounded-xl"></iframe>
                            <button type="button" class="text-red-500 hover:underline self-start" id="remove-file">Remove</button>
                        </div>
                    `;
                    addRemoveListener();
                };
                reader.readAsDataURL(file);
            } else {
                const icon = fileIcons['doc'];
                filePreview.innerHTML = `
                    <div class="flex items-center justify-between p-3 border rounded-xl bg-gray-100 dark:bg-gray-700">
                        <div class="flex items-center gap-3">${icon}<span class="truncate font-medium">${file.name}</span></div>
                        <button type="button" class="text-red-500 hover:underline" id="remove-file">Remove</button>
                    </div>
                `;
                addRemoveListener();
            }
            dropZone.classList.add('opacity-50', 'cursor-not-allowed');
        }

        function addRemoveListener() {
            const removeBtn = document.getElementById('remove-file');
            removeBtn.addEventListener('click', () => {
                fileInput.value = '';
                filePreview.innerHTML = '';
                dropZone.classList.remove('opacity-50', 'cursor-not-allowed');
            });
        }

        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
        });

        dropZone.addEventListener('dragleave', e => {
            dropZone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
        });

        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
            if(e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                renderFile(fileInput.files[0]);
            }
        });

        fileInput.addEventListener('change', () => {
            if(fileInput.files.length > 0) renderFile(fileInput.files[0]);
        });
    </script>
</x-app-layout>
