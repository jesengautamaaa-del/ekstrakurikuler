@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit User: {{ $user->name }}</h1>
        
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password (kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" name="password" id="password"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                    <select name="role" id="role" required
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                        onchange="toggleKelasField()">
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="pembina" {{ old('role', $user->role) == 'pembina' ? 'selected' : '' }}>Instruktur</option>
                        <option value="walikelas" {{ old('role', $user->role) == 'walikelas' ? 'selected' : '' }}>Wali Kelas</option>
                        <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>

                <div>
                    <label for="nomor_induk" class="block text-sm font-medium text-gray-700 mb-2">NIS/NIP *</label>
                    <input type="text" name="nomor_induk" id="nomor_induk" required value="{{ old('nomor_induk', $user->nomor_induk) }}"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div id="kelas-field" style="display: {{ $user->role == 'siswa' ? 'block' : 'none' }};">
                    <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Kelas {{ $user->role == 'siswa' ? '*' : '' }}</label>
                    <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $user->kelas) }}"
                        {{ $user->role == 'siswa' ? 'required' : '' }}
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                </div>

                <div>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" value="1" 
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                            class="form-checkbox">
                        <span class="ml-2">Aktif</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleKelasField() {
    const role = document.getElementById('role').value;
    const kelasField = document.getElementById('kelas-field');
    const kelasInput = document.getElementById('kelas');
    const kelasLabel = kelasField.querySelector('label');
    
    if (role === 'siswa') {
        kelasField.style.display = 'block';
        kelasInput.required = true;
        kelasLabel.innerHTML = 'Kelas *';
    } else {
        kelasField.style.display = 'none';
        kelasInput.required = false;
        kelasLabel.innerHTML = 'Kelas';
        kelasInput.value = '';
    }
}
</script>
@endsection




