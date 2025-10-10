<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-center mb-6 font-semibold text-3xl">Send your application</p>
                    <form id="applicationForm" action="{{ route('application.create') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-6">
                            <x-input-label for="comment" :value="__('comment')" />
                            <textarea id="comment" name="comment" rows="4"
                                class="resize-none block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="Enter your comment here...">{{ old('comment') }}</textarea>
                            <!-- <x-input-error :messages="$errors->get('comment')" class="mt-2" /> -->
                        </div>
                        <div class="mb-6">
                            <x-input-label for="files" :value="__('Files (Images & PDF only)')" />
                            <input id="files" class="block mt-1 w-full" type="file" name="files[]" multiple
                                accept=".pdf,.jpg,.jpeg,.png" />
                            <!-- <x-input-error :messages="$errors->get('files')" class="mt-2" />
                            <x-input-error :messages="$errors->get('files.*')" class="mt-2" /> -->
                            <p class="text-sm text-gray-500 mt-1">
                                Maximum 5 files, 2MB each. Allowed: PDF, JPG, JPEG, PNG
                            </p>
                        </div>
                        <div class="flex items-center justify-end">
                            <x-primary-button id="submitButton" type="submit">
                                {{ __('Submit Application') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('applicationForm').addEventListener('submit', function (event) {
            event.preventDefault();

            const form = event.target;
            const formData = new FormData(form);
            const button = document.getElementById('submitButton');
            button.disabled = true;
            button.innerText = 'Submitting...';
            form.querySelectorAll('.text-error').forEach(el => el.remove());

            fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(async response => {
                    if (response.ok) {
                        const data = await response.json();
                        alert(data.message);
                        form.reset();
                    } else {
                        const error = await response.json();
                        console.error('Error:', error);
                        if (error.errors) {
                            Object.keys(error.errors).forEach(key => {
                                const input = form.querySelector(`[id="${key}"]`);
                                if (input) {
                                    const errorDiv = document.createElement('div');
                                    errorDiv.classList.add('text-red-600', 'text-sm', 'mt-1', 'text-error');
                                    errorDiv.innerText = error.errors[key];
                                    input.parentNode.appendChild(errorDiv);
                                }
                            });
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                })
                .finally(() => {
                    button.disabled = false;
                    button.innerText = 'Submit Application';
                });
        });
    </script>
</x-app-layout>