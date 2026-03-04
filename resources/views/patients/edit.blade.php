<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2 class="mb-4">Edit Pasien</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('patients.update', $patient) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label><br>
            @if($patient->photo)
                <img src="{{ asset('storage/' . $patient->photo) }}" width="80" height="80" style="object-fit:cover;border-radius:8px" class="mb-2">
            @else
                <p class="text-muted">Tidak ada foto</p>
            @endif
            <input type="file" name="photo" class="form-control mt-2" accept="image/jpg,image/jpeg,image/png">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
        </div>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-warning">Update</button>
    </form>
</body>
</html>