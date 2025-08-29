@extends('layouts.app')

@section('content')
<form action="{{ route('category.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="font-semibold">Nama Kategori</label>
        <input type="text" name="name" class="border p-2 w-full rounded">
    </div>
    <div class="space-x-2">
        <button class="btn-green px-3 py-2 rounded">Simpan</button>
        <a href="{{ route('category.index') }}" class="btn-blue px-3 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
