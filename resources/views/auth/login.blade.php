<x-guest-layout>
    <h1 class="text-2xl font-extrabold text-brand tracking-tight">{{ __('Đăng nhập quản trị') }}</h1>
    <p class="text-sm text-slate-500 mt-1">{{ __('Dành cho quản trị viên và nhân viên Mixiang.') }}</p>

    @if (session('status'))<div class="mt-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm px-3 py-2">{{ session('status') }}</div>@endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold mb-1">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full h-11 rounded-xl border border-slate-300 px-3.5 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none @error('email') border-red-500 @enderror">
            @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold mb-1">{{ __('Mật khẩu') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full h-11 rounded-xl border border-slate-300 px-3.5 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
            @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-brand focus:ring-brand"> {{ __('Ghi nhớ đăng nhập') }}
        </label>
        <button type="submit" class="w-full h-12 rounded-full bg-brand text-white font-semibold shadow-md hover:bg-brand-dark transition">{{ __('Đăng nhập') }}</button>
    </form>
</x-guest-layout>
