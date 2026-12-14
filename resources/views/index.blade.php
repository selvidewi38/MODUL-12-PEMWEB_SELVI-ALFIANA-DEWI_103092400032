<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>

    <!-- Bootstrap 6 Alpha 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f2f3;
            font-family: Arial, sans-serif;
        }

        .main-container {
            max-width: 700px;
            margin: 20px auto;
            padding: 0 12px;
        }

        .card {
            background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 9px;
        }

        .card-body {
            padding: 12px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .form-control {
            font-size: 13px;
        }

        .table {
            font-size: 12px;
        }

        .table th {
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-sm {
            font-size: 11px;
        }

        .badge {
            font-size: 10px;
        }
    </style>
</head>

<body>

<div class="main-container">

    <!-- HEADER DAN LOGOUT -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3 class="mb-1">To Do List</h3>
            <small class="text-muted">
                Selamat datang, {{ auth()->user()->name }}!
            </small>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="btn-outline theme-danger btn-sm">
                Logout
            </button>
        </form>

    </div>

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="alert theme-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if($errors->any())
        <div class="alert theme-danger mb-3">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- FORM TAMBAH TUGAS -->
    <div class="card mb-2">
        <div class="card-body">

            <div class="mb-2">
                <small class="fw-bold">Tambah Tugas</small>
            </div>

            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <div class="mb-2">
                    <label class="form-label">Nama Tugas</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama tugas"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-2">
                    <label class="form-label">Deskripsi</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan deskripsi tugas"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit"
                        class="btn-solid theme-primary btn-sm">
                    Tambah
                </button>

            </form>

        </div>
    </div>

    <!-- DAFTAR TUGAS -->
    <div class="card">
        <div class="card-body">

            <small class="fw-bold">Daftar Tugas</small>

            <div class="table-responsive mt-2">

                <table class="table table-sm table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tasks as $task)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $task->name }}
                                </td>

                                <td>
                                    {{ $task->description }}
                                </td>

                                <td>
                                    @if($task->status == 'completed')

                                        <span class="badge theme-success rounded-pill">
                                            completed
                                        </span>

                                    @else

                                        <span class="badge theme-warning rounded-pill">
                                            pending
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <!-- TOMBOL EDIT -->
                                        <a
                                            href="{{ route('tasks.edit', $task->id) }}"
                                            class="btn-outline theme-primary btn-sm"
                                        >
                                            Edit
                                        </a>

                                        <!-- TOMBOL HAPUS -->
                                        <form
                                            action="{{ route('tasks.destroy', $task->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus tugas ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-outline theme-danger btn-sm"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    Belum ada tugas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

</body>
</html>
