@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit User</h1>
        <p class="text-sm text-gray-500">Perbarui data akun: {{ $user->username }} - {{ $user->nama }}</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @method('PUT')
            @include('admin.users._form', ['submitLabel' => 'Update'])
        </form>
    </div>
</div>
@endsection
