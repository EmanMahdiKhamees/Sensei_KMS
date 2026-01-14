<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information, email address, and profile picture.") }}
        </p>
    </header>

    {{-- فورم إرسال إعادة التحقق من البريد (نتركه مثل ما هو) --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- فورم تعديل البيانات + الصورة --}}
    <form
        method="post"
        action="{{ route('profile.update') }}"
        class="mt-6 space-y-6"
        enctype="multipart/form-data" {{-- مهم عشان الصورة --}}
    >
        @csrf
        @method('patch')

        {{-- Avatar preview + upload --}}
        <div class="flex items-center gap-4">
            @php
                $avatarUrl = $user->avatar_url ?? null;
                $initial   = strtoupper(mb_substr($user->name, 0, 1));
            @endphp

            {{-- الصورة الحالية أو أول حرف --}}
            @if($avatarUrl)
                <img
                    src="{{ $avatarUrl }}"
                    alt="{{ $user->name }}"
                    class="w-16 h-16 rounded-full object-cover"
                >
            @else
                <div
                    class="w-16 h-16 rounded-full flex items-center justify-center text-white text-xl font-semibold"
                    style="background:#008f6b; padding: 1rem;"
                >
                    {{ $initial }}
                </div>
            @endif

            <div class="flex-1">
                <x-input-label for="avatar" :value="__('Profile Picture (optional)')" />
                <input
                    id="avatar"
                    name="avatar"
                    type="file"
                    accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-600
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-md file:border-0
                           file:text-sm file:font-semibold
                           file:bg-emerald-50 file:text-emerald-700
                           hover:file:bg-emerald-100"
                >
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />

                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('Allowed types: jpg, jpeg, png, webp.') }}
                </p>
            </div>
        </div>

        {{-- Name --}}
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button
                            form="send-verification"
                            class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
