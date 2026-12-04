<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Responden - GlowAnalytics</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8fb;
            padding: 30px;
            color: #71344e;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        h2 {
            color: #71344e;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #e5b9ca;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn-save {
            margin-top: 22px;
            padding: 10px 20px;
            background: #d96887;
            color: white;
            border: none;
            border-radius: 9px;
            cursor: pointer;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background: #f6b8cf;
            color: #71344e;
            text-decoration: none;
            border-radius: 9px;
            margin-top: 22px;
        }

        .error {
            color: #c0395b;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Data Responden</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('respondents.store') }}" method="POST">
        @csrf

        <label>Nama Responden</label>
        <input type="text" name="name"
               value="{{ old('name') }}" required>

        <label>Umur</label>
        <input type="number" name="age" min="1"
               value="{{ old('age') }}" required>

        <label>Jenis Kelamin</label>
        <select name="gender" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label>Jenis Kulit</label>
        <select name="skin_type" required>
            <option value="">-- Pilih Jenis Kulit --</option>
            <option value="Normal" {{ old('skin_type') == 'Normal' ? 'selected' : '' }}>Normal</option>
            <option value="Kering" {{ old('skin_type') == 'Kering' ? 'selected' : '' }}>Kering</option>
            <option value="Berminyak" {{ old('skin_type') == 'Berminyak' ? 'selected' : '' }}>Berminyak</option>
            <option value="Kombinasi" {{ old('skin_type') == 'Kombinasi' ? 'selected' : '' }}>Kombinasi</option>
            <option value="Sensitif" {{ old('skin_type') == 'Sensitif' ? 'selected' : '' }}>Sensitif</option>
        </select>

        <label>Pekerjaan</label>
        <input type="text" name="occupation"
               value="{{ old('occupation') }}">

        <br>

        <button type="submit" class="btn-save">
            Simpan Responden
        </button>

        <a href="{{ route('respondents.index') }}" class="btn-back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>