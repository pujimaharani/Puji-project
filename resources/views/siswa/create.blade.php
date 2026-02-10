<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h3>Form Tambah Siswa</h3>
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="kelas_id" class="form-label">Kelas</label>
              <select class="form-control" id="kelas_id" name="kelas_id" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                  <option value="{{ $k->id }}">{{ $k->nama_kelas }} - {{ $k->jurusan }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis"name="nis">
            </div>
            <div class="mb-3">
                <label for="nama_siswa"class="form-label">Nama Siswa</label>
                <input type="text"class="form-control" id="nama_siswa"name="nama_siswa">
            </div>
             <div class="mb-3">
                <label for="jenis_kelamin"class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="" class="form-control">
                  <option value="L">Laki Laki</option>
                  <option value="P">Perempuan</option>
                </select>   
            </div>
             <div class="mb-3">
                <label for="tanggal_lahir"class="form-label">Tanggal Lahir</label>
                <input type="date"class="form-control" id="tanggal_lahir"name="tanggal_lahir">
            </div>
             <div class="mb-3">
                <label for="alamat"class="form-label">Alamat</label>
                <input type="text"class="form-control" id="alamat"name="alamat">
            </div>
             <div class="mb-3">
                <label for="email"class="form-label">Email</label>
                <input type="text"class="form-control" id="email"name="email">
            </div>
             <div class="mb-3">
                <label for="no_telepon"class="form-label">No Telepon</label>
                <input type="text"class="form-control" id="no_telepon"name="no_telepon">
            </div>
            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>