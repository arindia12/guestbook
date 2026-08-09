<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guestbook - Guest Form</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,500,600,700" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .card {
            background: #fff;
            width: 100%;
            max-width: 600px;
            border-radius: 10px;
            padding: 40px 48px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        h1 {
            text-align: center;
            font-weight: 600;
            color: #3a3b45;
            margin: 0 0 8px;
        }
        .subtitle {
            text-align: center;
            color: #858796;
            margin: 0 0 32px;
        }
        .form-group { margin-bottom: 20px; }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
        label {
            display: block;
            color: #5a5c69;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d3e2;
            border-radius: 6px;
            font-family: inherit;
            font-size: 15px;
            color: #3a3b45;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4e73df;
        }
        textarea { resize: vertical; min-height: 80px; }
        .is-invalid { border-color: #e74a3b; }
        .invalid-feedback { color: #e74a3b; font-size: 13px; margin-top: 4px; }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #4e73df;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-submit:hover { background: #375bd2; }
        @media (max-width: 576px) {
            .form-row { flex-direction: column; gap: 0; }
            .card { padding: 28px 24px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Guestbook</h1>
        <p class="subtitle">Please fill in your data before your visit.</p>

        @if (session('success'))
            <p style="color: #1cc88a; text-align: center; margin-bottom: 20px;">{{ session('success') }}</p>
        @endif

        <form action="{{ route('guest.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama">Full Name</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Enter your full name" class="@error('nama') is-invalid @enderror">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="telp">Phone Number</label>
                    <input type="text" name="telp" id="telp" value="{{ old('telp') }}" placeholder="08xxxxxxxxxx" class="@error('telp') is-invalid @enderror">
                    @error('telp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="name@example.com" class="@error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="asal_instansi">Organization / Institution</label>
                <input type="text" name="asal_instansi" id="asal_instansi" value="{{ old('asal_instansi') }}" placeholder="Company or institution name" class="@error('asal_instansi') is-invalid @enderror">
                @error('asal_instansi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Address</label>
                <textarea name="alamat" id="alamat" placeholder="Your current address" class="@error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="karyawan_id">Employee to Visit</label>
                <select name="karyawan_id" id="karyawan_id" class="@error('karyawan_id') is-invalid @enderror">
                    <option value="">-- Select Employee --</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('karyawan_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->nama }} - {{ $employee->jabatan }}
                        </option>
                    @endforeach
                </select>
                @error('karyawan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="keperluan">Purpose of Visit</label>
                <textarea name="keperluan" id="keperluan" placeholder="Explain the purpose of your visit" class="@error('keperluan') is-invalid @enderror">{{ old('keperluan') }}</textarea>
                @error('keperluan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Submit</button>
        </form>
    </div>
</body>
</html>