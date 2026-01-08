@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Detail User: {{ $user->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    Kembali
                </a>
            </div>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Role</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : ($user->role == 'pembina' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">NIS/NIP</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->nomor_induk }}</dd>
                </div>

                @if($user->role == 'siswa' && $user->kelas)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Kelas</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->kelas }}</dd>
                </div>
                @endif

                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($user->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                        @endif
                    </dd>
                </div>

                @if($user->alamat)
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->alamat }}</dd>
                </div>
                @endif

                @if($user->no_telepon)
                <div>
                    <dt class="text-sm font-medium text-gray-500">No. Telepon</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->no_telepon }}</dd>
                </div>
                @endif

                <div>
                    <dt class="text-sm font-medium text-gray-500">Dibuat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d M Y H:i') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Diperbarui</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('d M Y H:i') }}</dd>
                </div>
            </dl>

            @if($user->role == 'pembina')
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ekstrakurikuler yang Dibina</h3>
                @if($user->ekstrakurikulerDibina->count() > 0)
                    <ul class="space-y-2">
                        @foreach($user->ekstrakurikulerDibina as $eks)
                        <li class="text-sm text-gray-900">
                            <a href="{{ route('admin.ekstrakurikuler.show', $eks) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $eks->nama }}
                            </a>
                            - {{ $eks->anggota()->where('status', 'active')->count() }} anggota aktif
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-500">Belum ada ekstrakurikuler</p>
                @endif
            </div>
            @endif

            @if($user->role == 'siswa')
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pendaftaran</h3>
                <p class="text-sm text-gray-500">Total: {{ $user->pendaftaran->count() }} pendaftaran</p>
            </div>

            <div class="mt-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ekstrakurikuler yang Diikuti</h3>
                <p class="text-sm text-gray-500">Total: {{ $user->anggota()->where('status', 'active')->count() }} ekstrakurikuler aktif</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection




