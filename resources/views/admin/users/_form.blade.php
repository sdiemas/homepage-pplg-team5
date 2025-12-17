@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- Username --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Username (NIS)
        </label>
        <input type="text" name="username"
               value="{{ old('username', $user->username ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 text-sm
                      focus:ring-2 focus:ring-teal-500
                      @error('username') border-red-500 @enderror"
               required>
        @error('username')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama Lengkap
        </label>
        <input type="text" name="nama"
               value="{{ old('nama', $user->nama ?? '') }}"
               class="w-full border rounded-lg px-3 py-2 text-sm
                      focus:ring-2 focus:ring-teal-500
                      @error('nama') border-red-500 @enderror"
               required>
        @error('nama')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Role --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Role
        </label>
        <select name="role" id="roleSelect"
                class="w-full border rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-teal-500
                       @error('role') border-red-500 @enderror"
                required>
            <option value="siswa"
                {{ old('role', $user->role ?? request('role','siswa')) == 'siswa' ? 'selected' : '' }}>
                Siswa
            </option>
            <option value="admin"
                {{ old('role', $user->role ?? request('role','siswa')) == 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
        @error('role')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kelas --}}
    <div id="kelasWrapper">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Kelas
        </label>

        <select name="kelas"
                class="w-full border rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-teal-500
                       @error('kelas') border-red-500 @enderror">
            <option value="">Pilih Kelas</option>

            @foreach($kelasList as $kls)
                <option value="{{ $kls->nama }}"
                    {{ old('kelas', $user->kelas ?? '') == $kls->nama ? 'selected' : '' }}>
                    {{ $kls->nama }}
                </option>
            @endforeach
        </select>

        @error('kelas')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Password
            @isset($user)
                <span class="text-xs text-gray-500">(kosongkan jika tidak diganti)</span>
            @endisset
        </label>

        <div class="relative">
            <input type="password"
                   name="password"
                   id="passwordInput"
                   class="w-full border rounded-lg px-3 py-2 pr-12 text-sm
                          focus:ring-2 focus:ring-teal-500
                          @error('password') border-red-500 @enderror"
                   {{ !isset($user) ? 'required' : '' }}>

            <button type="button"
                    onclick="togglePassword('passwordInput', this)"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-700">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        @error('password')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Konfirmasi Password
        </label>

        <div class="relative">
            <input type="password"
                   name="password_confirmation"
                   id="passwordConfirmInput"
                   class="w-full border rounded-lg px-3 py-2 pr-12 text-sm
                          focus:ring-2 focus:ring-teal-500">

            <button type="button"
                    onclick="togglePassword('passwordConfirmInput', this)"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-700">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

</div>

{{-- Action --}}
<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('admin.users.index', ['role' => request('role', $user->role ?? 'siswa')]) }}"
       class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2 text-sm bg-teal-700 text-white rounded-lg hover:bg-teal-800">
        {{ $submitLabel }}
    </button>
</div>

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon  = button.querySelector('i');

        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    function toggleKelasField() {
        const role = document.getElementById('roleSelect')?.value;
        const wrapper = document.getElementById('kelasWrapper');
        if (!wrapper) return;

        wrapper.style.display = (role === 'admin') ? 'none' : 'block';
    }

    document.getElementById('roleSelect')?.addEventListener('change', toggleKelasField);
    toggleKelasField();
</script>
@endpush
