@extends('layouts.app')

@section('content')
<div class="bg-white/70 backdrop-blur-md shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-bold text-green-800 mb-4">🌿 Daftar Todo</h2>

    <table class="w-full border-collapse rounded-lg overflow-hidden shadow">
        <thead>
            <tr class="bg-gradient-to-r from-green-400 to-green-600 text-white">
                <th class="p-3 border">Judul</th>
                <th class="p-3 border">Deskripsi</th>
                <th class="p-3 border">Status</th>
                <th class="p-3 border">Kategori</th>
                <th class="p-3 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($todos as $todo)
            <tr class="hover:bg-green-50 transition">
                <td class="p-3 border">{{ $todo->title }}</td>
                <td class="p-3 border">{{ $todo->description }}</td>
                <td class="p-3 border text-center">
                    <button 
                        onclick="toggleStatus({{ $todo->id }}, '{{ $todo->status }}', this)" 
                        class="px-3 py-1 rounded-full font-semibold transition
                               {{ $todo->status == 'Selesai' 
                                    ? 'bg-green-500 text-white hover:bg-green-600' 
                                    : 'bg-yellow-400 text-gray-800 hover:bg-yellow-500' }}">
                        {{ $todo->status }}
                    </button>
                </td>
                <td class="p-3 border">{{ $todo->category->name }}</td>
                <td class="p-3 border text-center">
                    <a href="{{ route('todo.edit', $todo) }}" 
                       class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('todo.destroy', $todo) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
async function toggleStatus(id, currentStatus, el) {
    let response = await fetch(`/todo/${id}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    });
    let data = await response.json();

    // update teks tombol
    el.textContent = data.status;

    // update warna tombol sesuai status
    if (data.status === "Selesai") {
        el.classList.remove("bg-yellow-400", "text-gray-800", "hover:bg-yellow-500");
        el.classList.add("bg-green-500", "text-white", "hover:bg-green-600");
    } else {
        el.classList.remove("bg-green-500", "text-white", "hover:bg-green-600");
        el.classList.add("bg-yellow-400", "text-gray-800", "hover:bg-yellow-500");
    }
}
</script>
@endsection
