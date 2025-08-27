<x-action-section>
    <x-slot name="title">
        {{ __('Delete Account') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Permanently delete your account.') }}
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl text-sm text-gray-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </div>

        <div class="mt-5">
            <form method="POST" action="{{ route('user.destroy') }}" onsubmit="return confirmDelete()">
                @csrf
                @method('DELETE')

                <div>
                    <x-label for="password" value="{{ __('Confirm Password') }}" />
                    <x-input type="password" name="password" id="password" class="mt-1 block w-full"
                        placeholder="{{ __('Password') }}" autocomplete="current-password" required />
                    @error('password')
                        <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-4">
                    <x-danger-button type="submit">
                        {{ __('Delete Account') }}
                    </x-danger-button>
                </div>
            </form>
        </div>

        <script>
            function confirmDelete() {
                return confirm("Are you sure you want to delete your account? This action cannot be undone.");
            }
        </script>
    </x-slot>
</x-action-section>
