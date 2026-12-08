<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Testing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <div class="card bg-secondary p-4">
        <h2 class="text-info">ELFRIDA P13</h2>
        <h4>SQL Injection Testing System</h4>
        <p>Demonstrasi kerentanan SQL Injection dan pencegahannya menggunakan Laravel.</p>

        <hr>

        <h5>Pengujian Pencarian Mahasiswa</h5>

        <form method="GET">
            <input type="text" name="nama"
                class="form-control mb-3"
                placeholder="Masukkan nama mahasiswa"
                value="{{ $nama }}">

            <button type="submit"
                formaction="/vulnerable"
                class="btn btn-danger">
                Test Vulnerable
            </button>

            <button type="submit"
                formaction="/secure"
                class="btn btn-success">
                Test Secure
            </button>
        </form>

        @if($method)
            <div class="card bg-dark mt-4 p-3">
                <h5>Hasil Pengujian</h5>
                <p>Metode: {{ $method }}</p>

                @forelse($data as $mhs)
                    <hr>
                    <p>
                        NIM: {{ $mhs->nim }}<br>
                        Nama: {{ $mhs->nama }}<br>
                        Prodi: {{ $mhs->prodi }}
                    </p>
                @empty
                    <p>Data tidak ditemukan.</p>
                @endforelse

                <hr>
                <p>Total data ditemukan: {{ count($data) }}</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>