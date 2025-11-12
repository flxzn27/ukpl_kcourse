<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = auth()->user();

        // 🔥 Arahkan otomatis sesuai role
        if ($user->role === 'admin') {
            $this->redirectIntended(default: '/admin/kursus', navigate: true);
        } else {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
        }
    }
};
?>


<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-6">
        <!-- Email Address -->
        <div>
            {{-- Tambahkan tanda bintang seperti di gambar --}}
            <x-input-label for="email">
                {{ __('Email') }} <span class="text-red-500">*</span>
            </x-input-label>
            
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            {{-- Tambahkan tanda bintang seperti di gambar --}}
            <x-input-label for="password">
                {{ __('Password') }} <span class="text-red-500">*</span>
            </x-input-label>

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Tombol Login -->
        <div>
            {{-- Ganti x-primary-button dengan button biasa untuk styling kustom --}}
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="flex w-full justify-center rounded-lg bg-orange-500 px-4 py-3 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-orange-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition duration-150 ease-in-out">
                <span wire:loading.remove>
                    {{ __('Log In') }}
                </span>
                {{-- Tambahkan indikator loading --}}
                <span wire:loading>
                    Processing...
                </span>
            </button>
        </div>

        <!-- Link "Forgot" dan "Apply Now" -->
        <div class="text-center text-sm space-y-2">
            @if (Route::has('password.request'))
                <a class="font-semibold text-gray-700 hover:text-gray-900" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            {{-- Tambahkan link "Apply Now" (mengarah ke registrasi) --}}
            <p class="text-gray-600">
                {{ __("Don't have an account?") }}
                @if (Route::has('register'))
                    <a class="font-semibold text-orange-600 hover:text-orange-500" href="{{ route('register') }}" wire:navigate>
                        {{ __('Apply Now') }}
                    </a>
                @endif
            </p>
        </div>
    </form>
</div>