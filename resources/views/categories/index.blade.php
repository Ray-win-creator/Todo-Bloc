@extends('layouts.app')

@section('content')
<a href="{{ route('category.create') }}" class="btn-green px-3 py-2 rounded mb-2 inline-block">Tambah Kategori</a>

<table class="w-full mt-2 border-collapse border border-green-200">
    <thead class="bg-green-100">
        <tr>
            <th class="p-2 border border-green-200">ID</th>
            <th class="p-2 border border-green-200">Nama</th>
            <th class="p-2 border border-green-200">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
        <tr class="hover:bg-green-50">
            <td class="p-2 border border-green-200">{{ $category->id }}</td>
            <td class="p-2 border border-green-200">{{ $category->name }}</td>
            <td class="p-2 border border-green-200 space-x-2">
                <a href="{{ route('category.edit', $category) }}" class="btn-blue px-2 py-1 rounded">Edit</a>
                <form action="{{ route('category.destroy', $category) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="btn-red px-2 py-1 rounded">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
