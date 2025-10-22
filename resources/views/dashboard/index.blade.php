@extends('layout')

@section('content')
<div class="container py-5">

    {{-- Alert --}}
    @foreach (['succsessUpdate' => 'success', 'successDelete' => 'warning', 'done' => 'success', 'notAllowed' => 'danger', 'addTodo' => 'success'] as $key => $type)
        @if (Session::get($key))
            <div class="alert alert-{{ $type }} text-center shadow-sm">
                {{ Session::get($key) }}
            </div>
        @endif
    @endforeach

    {{-- Card Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white fw-semibold">
            <i class="bi bi-list-task me-2"></i> Daftar Kegiatan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Kegiatan</th>
                            <th>Deskripsi</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($todos as $todo)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $todo['title'] }}</td>
                                <td>{{ $todo['description'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($todo['date'])->format('j F, Y') }}</td>
                                <td>
                                    <span class="badge {{ $todo['status'] == 1 ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $todo['status'] == 1 ? 'Completed' : 'On-Process' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('todo.edit', $todo['id']) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('todo.destroy', $todo['id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash3"></i> Hapus
                                            </button>
                                        </form>
                                        @if ($todo['status'] == 0)
                                            <form action="{{ route('todo.update-complated', $todo['id']) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-circle"></i> Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
