<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Applicant') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-2xl overflow-hidden transition-all duration-500">
                <div class="p-8 space-y-6">

                    <form method="POST" action="{{ route('applicants.update', $applicant) }}" enctype="multipart/form-data" id="applicant-form" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- First Name --}}
                            <div class="relative">
                                <input type="text" name="first_name" value="{{ old('first_name', $applicant->first_name) }}" required
                                       class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('first_name') border-red-500 @enderror"
                                       placeholder="First Name">
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">First Name</label>
                                @error('first_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Last Name --}}
                            <div class="relative">
                                <input type="text" name="last_name" value="{{ old('last_name', $applicant->last_name) }}" required
                                       class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('last_name') border-red-500 @enderror"
                                       placeholder="Last Name">
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">Last Name</label>
                                @error('last_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Email --}}
                            <div class="relative">
                                <input type="email" name="email" value="{{ old('email', $applicant->email) }}" required
                                       class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                       placeholder="Email">
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">Email</label>
                                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="relative">
                                <input type="text" name="phone" value="{{ old('phone', $applicant->phone) }}"
                                       class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('phone') border-red-500 @enderror"
                                       placeholder="Phone">
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">Phone</label>
                                @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Position Applied --}}
                            <div class="relative">
                                <input type="text" name="position_applied" value="{{ old('position_applied', $applicant->position_applied) }}"
                                       class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('position_applied') border-red-500 @enderror"
                                       placeholder="Position Applied">
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">Position Applied</label>
                                @error('position_applied') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Status --}}
                            <div class="relative">
                                <select name="status"
                                        class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('status') border-red-500 @enderror">
                                    <option value="pending" {{ old('status', $applicant->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $applicant->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status', $applicant->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="hired" {{ old('status', $applicant->status) == 'hired' ? 'selected' : '' }}>Hired</option>
                                </select>
                                @error('status') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Resume --}}
                            <div class="md:col-span-2 relative">
                                <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Resume (PDF, DOC, DOCX)</label>

                                <label id="drop-zone" tabindex="0"
                                       class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 p-6 text-center cursor-pointer transition-colors hover:bg-gray-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    <p class="text-gray-500 dark:text-gray-300 mb-2">Drag & Drop your resume here or click to browse</p>
                                    <p class="text-gray-400 text-sm">Accepted formats: PDF, DOC, DOCX</p>
                                    <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" class="hidden" />
                                </label>

                                <div id="file-preview" class="mt-2 text-gray-700 dark:text-gray-200 flex flex-col gap-2">
                                    <span id="file-name" class="font-medium">{{ $applicant->resume_path ? basename($applicant->resume_path) : '' }}</span>

                                    {{-- PDF preview iframe --}}
                                    <iframe id="file-frame" src="{{ $applicant->resume_path ? asset('storage/'.$applicant->resume_path) : '' }}" class="{{ $applicant->resume_path && str_ends_with($applicant->resume_path, '.pdf') ? '' : 'hidden' }} w-full h-64 border rounded-lg"></iframe>

                                    {{-- DOC/DOCX icon preview --}}
                                    <div id="doc-preview" class="{{ $applicant->resume_path && !str_ends_with($applicant->resume_path, '.pdf') ? 'flex' : 'hidden' }} items-center gap-2 text-gray-800 dark:text-gray-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zM6 4h7v5h5v11H6V4zm8 0v5h5l-5-5z"/></svg>
                                        <span id="doc-file-name" class="truncate">{{ $applicant->resume_path ? basename($applicant->resume_path) : '' }}</span>
                                    </div>

                                    <button type="button" id="remove-file" class="{{ $applicant->resume_path ? '' : 'hidden' }} text-red-500 hover:underline self-start">Remove</button>
                                </div>

                                @error('resume') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="md:col-span-2 relative">
                                <textarea name="notes" rows="4"
                                          class="peer w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent p-4 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                                          placeholder="Notes">{{ old('notes', $applicant->notes) }}</textarea>
                                <label class="absolute left-4 top-3 text-gray-500 dark:text-gray-300 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-focus:top-3 peer-focus:text-sm peer-focus:text-blue-500">Notes</label>
                                @error('notes') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="mt-8 flex justify-end gap-4">
                            <a href="{{ route('applicants.index') }}" class="px-6 py-3 bg-gray-500 dark:bg-gray-600 text-white rounded-xl hover:bg-gray-600 dark:hover:bg-gray-500 transition">Cancel</a>
                            <button type="submit" class="px-6 py-3 bg-blue-600 dark:bg-blue-500 text-white rounded-xl hover:bg-blue-700 dark:hover:bg-blue-600 transition">Update Applicant</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('resume');
        const fileNameSpan = document.getElementById('file-name');
        const removeBtn = document.getElementById('remove-file');
        const fileFrame = document.getElementById('file-frame');
        const docPreview = document.getElementById('doc-preview');
        const docFileName = document.getElementById('doc-file-name');

        dropZone.addEventListener('click', () => { if(!fileInput.disabled) fileInput.click(); });
        dropZone.addEventListener('dragover', e => { 
            e.preventDefault(); 
            if(!fileInput.disabled) dropZone.classList.add('bg-blue-50', 'dark:bg-blue-900'); 
        });
        dropZone.addEventListener('dragleave', e => { dropZone.classList.remove('bg-blue-50', 'dark:bg-blue-900'); });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('bg-blue-50', 'dark:bg-blue-900');
            if(fileInput.disabled) return;
            if(e.dataTransfer.files.length > 0) fileInput.files = e.dataTransfer.files;
            handleFile(fileInput.files[0]);
        });

        fileInput.addEventListener('change', () => handleFile(fileInput.files[0]));

        removeBtn.addEventListener('click', () => { 
            fileInput.value = ''; 
            fileNameSpan.textContent = ''; 
            removeBtn.classList.add('hidden'); 
            fileInput.disabled = false;

            fileFrame.src = '';
            fileFrame.classList.add('hidden');
            docPreview.classList.add('hidden');

            dropZone.classList.remove('opacity-50', 'cursor-not-allowed');
        });

        function handleFile(file) {
            if(!file) return;

            const validTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];

            if(!validTypes.includes(file.type)) { 
                alert('Invalid file type'); 
                fileInput.value = '';
                return; 
            }

            fileNameSpan.textContent = file.name;
            removeBtn.classList.remove('hidden');
            fileInput.disabled = true;
            dropZone.classList.add('opacity-50', 'cursor-not-allowed');

            // Reset previews
            fileFrame.src = '';
            fileFrame.classList.add('hidden');
            docPreview.classList.add('hidden');

            if(file.type === 'application/pdf') {
                const reader = new FileReader();
                reader.onload = function(e) {
                    fileFrame.src = e.target.result;
                    fileFrame.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                docFileName.textContent = file.name;
                docPreview.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>
