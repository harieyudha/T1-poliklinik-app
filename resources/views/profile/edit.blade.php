<x-layouts.app title="Profil & Ganti Password">

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Profil</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola informasi akun dan keamanan password Anda.</p>
        </div>

        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-6">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Informasi Akun</h3>
            </div>
            <div class="px-6 py-5 grid gap-4 sm:grid-cols-2 text-sm">
                <div>
                    <p class="text-slate-500">Nama</p>
                    <p class="font-semibold text-slate-800">{{ $user->nama }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Email</p>
                    <p class="font-semibold text-slate-800">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Role</p>
                    <p class="font-semibold text-slate-800">{{ ucfirst($user->role) }}</p>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Ganti Password</h3>
            </div>
            <div class="card-body p-6">
                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @php
                        $confirmationError = collect($errors->get('password'))
                            ->first(fn ($message) => $message === 'Konfirmasi password tidak cocok.');
                        $passwordErrors = collect($errors->get('password'))
                            ->reject(fn ($message) => $message === 'Konfirmasi password tidak cocok.');
                    @endphp

                    <div class="mb-4">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama
                        </label>
                        <input id="current_password" type="password" name="current_password"
                            autocomplete="current-password" required
                            class="input input-bordered w-full @error('current_password') input-error @enderror">
                        @error('current_password')
                            <span class="text-error text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru
                        </label>
                        <input id="password" type="password" name="password" autocomplete="new-password"
                            minlength="8" required
                            class="input input-bordered w-full {{ $passwordErrors->isNotEmpty() ? 'input-error' : '' }}">
                        <p class="text-xs text-slate-500 mt-1">Minimal 8 karakter.</p>
                        @foreach ($passwordErrors as $message)
                            <span class="text-error text-sm mt-1 block">{{ $message }}</span>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            autocomplete="new-password" minlength="8" required
                            class="input input-bordered w-full {{ $confirmationError ? 'input-error' : '' }}">
                        @if ($confirmationError)
                            <span class="text-error text-sm mt-1 block">{{ $confirmationError }}</span>
                        @endif
                    </div>

                    <button type="submit"
                        class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl text-sm font-semibold transition">
                        <i class="fas fa-key"></i>
                        Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-layouts.app>
