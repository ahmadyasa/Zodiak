<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Zodiak Modern</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --card-bg: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* TABLE */
        .table-container {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f5f9;
            padding: 16px;
            font-size: 13px;
            text-transform: uppercase;
            color: #64748b;
            text-align: left;
        }

        td {
            padding: 16px;
            border-top: 1px solid #f1f5f9;
        }

        /* BUTTONS */
        button {
            font-family: inherit;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }

        .btn-add {
            background: var(--primary);
            color: white;
            margin-bottom: 20px;
        }

        .btn-add:hover { background: var(--primary-hover); }

        .btn-edit {
            background: #6366f1;
            color: white;
            padding: 6px 12px;
        }

        /* Tombol Batal Sesuai Request */
        .btn-batal {
            background: var(--danger);
            color: white;
            width: 100%; /* Memastikan area klik luas */
            text-align: center; /* Teks di tengah */
            display: block; /* Agar margin auto bekerja */
            margin-top: 8px;
        }

        .btn-batal:hover {
            background: var(--danger-hover);
            transform: scale(1.02);
        }

        .btn-submit {
            background: var(--primary);
            color: white;
            width: 100%;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            width: 100%;
            max-width: 380px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-content h2 {
            margin-bottom: 20px;
            text-align: center;
            font-size: 20px;
        }

        /* FORM ELEMENTS */
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #475569;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 15px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .button-group {
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>✨ Data Zodiak</h1>
        <button id="openTambah" class="btn-add">+ Tambah Data</button>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Zodiak</th>
                        <th>Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                    <tr>
                        <td><strong>{{ $post->nama }}</strong></td>
                        <td>{{ $post->zodiak }}</td>
                        <td>{{ $post->tgl }}</td>
                        <td>
                            <button class="btn-edit" onclick="openEdit({{ $post->id }}, '{{ $post->nama }}', '{{ $post->zodiak }}', '{{ $post->tgl }}')">Edit</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 30px; color: #94a3b8;">Tidak ada data ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalTambah" class="modal-overlay">
        <div class="modal-content">
            <h2>Tambah Data</h2>
            <form action="{{ route('index.store') }}" method="POST">
                @csrf
                <label>Nama</label>
                <input type="text" name="nama" placeholder="Masukkan nama..." required>

                <label>Zodiak</label>
                <select name="zodiak" required>
                    <option value="">🔮 Pilih Zodiak</option>
                    <option value="Aries">♈ Aries</option>
                    <option value="Taurus">♉ Taurus</option>
                    <option value="Gemini">♊ Gemini</option>
                    <option value="Cancer">♋ Cancer</option>
                    <option value="Leo">♌ Leo</option>
                    <option value="Virgo">♍ Virgo</option>
                    <option value="Libra">♎ Libra</option>
                    <option value="Scorpio">♏ Scorpio</option>
                    <option value="Sagitarius">♐ Sagitarius</option>
                    <option value="Capricorn">♑ Capricorn</option>
                    <option value="Aquarius">♒ Aquarius</option>
                    <option value="Pisces">♓ Pisces</option>
                </select>

                <label>Tanggal Lahir</label>
                <input type="date" name="tgl" required>

                <div class="button-group">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <button type="button" class="btn-batal" onclick="closeModal('modalTambah')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="modal-overlay">
        <div class="modal-content">
            <h2>Edit Data</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <label>Nama</label>
                <input type="text" name="nama" id="editNama" required>

                <label>Zodiak</label>
                <select name="zodiak" id="editZodiak" required>
                    <option value="Aries">♈ Aries</option>
                    <option value="Taurus">♉ Taurus</option>
                    <option value="Gemini">♊ Gemini</option>
                    <option value="Cancer">♋ Cancer</option>
                    <option value="Leo">♌ Leo</option>
                    <option value="Virgo">♍ Virgo</option>
                    <option value="Libra">♎ Libra</option>
                    <option value="Scorpio">♏ Scorpio</option>
                    <option value="Sagitarius">♐ Sagitarius</option>
                    <option value="Capricorn">♑ Capricorn</option>
                    <option value="Aquarius">♒ Aquarius</option>
                    <option value="Pisces">♓ Pisces</option>
                </select>

                <label>Tanggal</label>
                <input type="date" name="tgl" id="editTgl" required>

                <div class="button-group">
                    <button type="submit" class="btn-submit">Perbarui</button>
                    <button type="button" class="btn-batal" onclick="closeModal('modalEdit')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Logic
        const modalTambah = document.getElementById('modalTambah');
        document.getElementById('openTambah').onclick = () => modalTambah.style.display = 'flex';

        function openEdit(id, nama, zodiak, tgl) {
            document.getElementById('modalEdit').style.display = 'flex';
            document.getElementById('editForm').action = `/index/${id}`;
            document.getElementById('editNama').value = nama;
            document.getElementById('editZodiak').value = zodiak;
            document.getElementById('editTgl').value = tgl;
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        // Close on click outside
        window.onclick = (e) => {
            if (e.target.classList.contains('modal-overlay')) {
                e.target.style.display = 'none';
            }
        }
    </script>

    {{-- Hapus --}}

    {{-- Button Hapus --}}
    <button id="hapus-data">Hapus</button>

    {{-- Form Hapus --}}
</body>

</html>
