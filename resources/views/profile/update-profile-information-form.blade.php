<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <h2 class="text-lg font-medium text-gray-900">
        {{ __('Profile Information') }}
    </h2>

    <p class="mt-1 text-sm text-gray-600">
        {{ __('Update your account\'s profile information and email address.') }}
    </p>

    <!-- Profile Photo -->
    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
        <div class="mt-4">
            <x-label for="photo" value="{{ __('Photo') }}" />

            <!-- Hidden File Input -->
            <input id="photo" name="photo" type="file" class="hidden" onchange="previewPhoto(event)" accept="image/jpeg, image/png, image/jpg, image/gif, image/svg+xml, image/webp" >

            <!-- Current Profile Photo -->
            <div class="mt-2" id="current-photo">
                <img src="{{ asset('storage/profile_photos/'.Auth::user()->profile_photo_url) }}"
                     alt="{{ Auth::user()->name }}"
                     class="rounded-full h-20 w-20 object-cover">
            </div>

            <!-- New Profile Photo Preview -->
            <div class="mt-2 hidden" id="photo-preview">
                <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center" id="preview-container"></span>
            </div>

            <x-secondary-button type="button" class="mt-2 mr-2" onclick="document.getElementById('photo').click()">
                {{ __('Select A New Photo') }}
            </x-secondary-button>

            @if (Auth::user()->profile_photo_path)
                <form id="delete-photo-form" method="POST" action="{{ route('profile.photo.delete') }}">
                    @csrf
                    @method('DELETE')
                    <x-secondary-button type="submit" class="mt-2">
                        {{ __('Remove Photo') }}
                    </x-secondary-button>
                </form>
            @endif

            @error('photo')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <!-- Name -->
    <div class="mt-4">
        <x-label for="name" value="{{ __('Name') }}" />
        <x-input id="name" name="name" type="text" class="mt-1 block w-full"
                 value="{{ old('name', Auth::user()->name) }}" autocomplete="name" required />
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div class="mt-4">
        <x-label for="email" value="{{ __('Email') }}" />
        <x-input id="email" name="email" type="email" class="mt-1 block w-full"
                 value="{{ old('email', Auth::user()->email) }}" autocomplete="username" required />
        @error('email')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && !Auth::user()->hasVerifiedEmail())
            <p class="text-sm mt-2 text-gray-600">
                {{ __('Your email address is unverified.') }}

                <form method="POST" action="{{ route('verification.send') }}" class="inline">
                    @csrf
                    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </form>
            </p>

            @if (session('status') === 'verification-link-sent')
                <p class="mt-2 font-medium text-sm text-green-600">
                    {{ __('A new verification link has been sent to your email address.') }}
                </p>
            @endif
        @endif
    </div>

    <!-- Save Button -->
    <div class="mt-6 flex items-center">
        <x-button>
            {{ __('Save') }}
        </x-button>
    </div>
</form>

<!-- JavaScript -->
<script>
    function previewPhoto(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        const previewContainer = document.getElementById('preview-container');
        const previewWrapper = document.getElementById('photo-preview');
        const currentPhoto = document.getElementById('current-photo');

        if (file) {
            reader.onload = function(e) {
                previewContainer.style.backgroundImage = `url('${e.target.result}')`;
                previewWrapper.classList.remove('hidden');
                currentPhoto.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
