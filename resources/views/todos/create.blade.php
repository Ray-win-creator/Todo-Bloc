@extends('layouts.app')

@section('content')
<form action="{{ route('todo.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="font-semibold">Judul</label>
        <input type="text" name="title" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="font-semibold">Deskripsi</label>
        <textarea name="description" class="border p-2 w-full rounded"></textarea>
    </div>
    <div>
        <label class="font-semibold">Status</label>
        <select name="status" class="border p-2 w-full rounded">
            <option value="Dikerjakan">Dikerjakan</option>
            <option value="Selesai">Selesai</option>
        </select>
    </div>
    <div>
        <label class="font-semibold">Kategori</label>
        <select name="category_id" class="border p-2 w-full rounded">
            @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="space-x-2">
        <button class="btn-green px-3 py-2 rounded">Simpan</button>
        <a href="{{ route('todo.index') }}" class="btn-blue px-3 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
