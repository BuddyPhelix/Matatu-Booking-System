<form method="POST" action="{{ route('user.update-password') }}">
    @csrf
    @method('PUT')

    <div class="col-span-6 sm:col-span-4">
        <x-label for="current_password" value="{{ __('Current Password') }}" />
        <x-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current_password" />
        @error('current_password') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
    </div>

    <div class="col-span-6 sm:col-span-4 mt-4">
        <x-label for="password" value="{{ __('New Password') }}" />
        <input  id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" @required(true) />
        @error('password') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
    </div>

    <div class="col-span-6 sm:col-span-4 mt-4">
        <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
        <input  id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" @required(true) />
        @error('password_confirmation') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
    </div>

   
    <div class="flex items-center justify-end mt-6">
        <x-button>
            {{ __('Save') }}
        </x-button>
    </div>
</form>
<div class="flex items-center justify-end mt-4">
     {{-- status --}}
     @if (session('status'))
     <div class="mb-4 font-medium text-sm text-green-600">
         {{ session('status') }}
     </div>
 @endif 
 {{-- any error --}}
    @if ($errors->any())
        <div class="mb-4 font-medium text-sm text-red-600">
            {{ $errors->first() }}
        </div>  
    @endif
</div>
