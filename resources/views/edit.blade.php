<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>

    <!-- Bootstrap 6 Alpha 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f2f3;
            font-family: Arial, sans-serif;
        }

        .edit-container {
            max-width: 480px;
            margin: 30px auto;
            padding: 0 12px;
        }

        .card {
            background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 10px;
        }

        .card-body {
            padding: 16px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="edit-container">

    <h2 class="fw-bold mb-3">Edit Tugas</h2>

    <div class="card">
        <div class="card-body">

            <!-- Notifikasi Error -->
            @if($errors->any())
                <div class="alert theme-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ route('tasks.update', $task->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <!-- Nama Tugas -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Tugas
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $task->name) }}"
                        required
                    >

                </div>

                <!-- Deskripsi -->
                <div class="mb-3">

                    <label class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('description', $task->description) }}</textarea>

                </div>

                <!-- Status -->
                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select"
                        required
                    >

                        <option
                            value="pending"
                            {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}
                        >
                            pending
                        </option>

                        <option
                            value="completed"
                            {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}
                        >
                            completed
                        </option>

                    </select>

                </div>

                <!-- Tombol -->
                <button
                    type="submit"
                    class="btn-solid theme-primary"
                >
                    Simpan
                </button>

                <a
                    href="{{ route('tasks.index') }}"
                    class="btn-outline theme-secondary"
                >
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
