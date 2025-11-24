<!DOCTYPE html>
<html>
<head>
    <title>Guest Registration</title>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap');

        * {
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            justify-content: center;
            align-items: center;
            display: flex;
            height: 100vh;
            background: linear-gradient(#5ebde6, #59F779);
            margin: 0;
        }

        h1 {
            text-align: center;
        }

        .container {
            background-color: #FAFAFA;
            width: 100%;
            max-width: 500px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            width: calc(100% - 14px);
            border: 1px solid #ccc;
            border-radius: 3px;
            outline: 0;
            padding: 7px;
            margin-bottom: 15px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 3px;
            background-color: #66FFB2;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px; /* Menambahkan jarak di bawah tombol submit */
        }

        .submit-btn:hover {
            background-color: #59F779;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 3px;
            background-color: #007bff; /* Warna tombol login */
            color: #fff; /* Warna teks tombol login */
            font-weight: bold;
            cursor: pointer;
        }

        .btn-login:hover {
            background-color: #0056b3; /* Warna hover tombol login */
        }

        .custom-select,
        .form-check-input {
            width: calc(100% - 14px);
            border: 1px solid #ccc;
            border-radius: 3px;
            padding: 7px;
            margin-bottom: 15px;
        }

        .form-check-label {
            margin-left: 5px;
        }

        .error {
            border-color: #dc3545;
            background-color: #f8d7da;
        }

        .error-message {
            color: #dc3545;
        }

        .center-link {
            text-align: center;
            margin-top: 15px;
        }

        /* Hide arrow increment buttons */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        .small-text {
            font-size: 12px; /* Decrease font size */
            color: grey; /* Change text color */
            font-style: italic; /* Make italic */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Guest Registration</h1>
        <?php
        // Generate a 6-digit random number
        $random_number = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        ?>
        <form action="{{ route('register.guest') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="token">Token Anda</label>
                <input type="text" id="token" name="token" value="{{ $random_number }}" class="form-control" readonly>
                <small id="nopolHelpBlock" class="form-text text-muted">Angka random yang akan menjadi barcode anda untuk check In/check Out</small>
            </div>
            <div class="form-group">
                <label for="nopol">Nopol</label>
                <input type="text" id="nopol" name="nopol" required class="form-control @error('nopol') error @enderror">
                <small id="nopolHelpBlock" class="form-text text-muted">Contoh : L 9999 ZZ</small>
                @error('nopol')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                <div id="nopol-error" class="error-message" style="display: none;">Tolong isi nopol sesuai format!!</div>
                
            </div>
            <div class="form-group">
                <label for="jenis">Jenis Kendaraan</label>
                <input type="text" id="jenis" name="jenis" class="form-control">
                <small id="nopolHelpBlock" class="form-text text-muted">Contoh : Vario Kuning</small>
            </div>
            <button type="submit" class="submit-btn">Registrasi</button>
            <a href="{{ route('login')}}" class="btn btn-login">Login</a>
            <small id="nopolHelpBlock" class="form-text text-muted">* Setelah melakukan registrasi, 
                buka file pdf yang otomatis terdownload berisi barcode anda, 
                gunakan untuk scan check In atau Check Out</small> <p></p>
        </form>
    </div>
    <!-- Include Bootstrap JS for form validation -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="{{ asset('js/jquery-1.10.2.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script>
    $(document).ready(function() {
        $('#nopol').on('input', function() {
            var value = $(this).val();
            if (!(/^[A-Za-z]{1,2}\s[0-9]{1,4}\s[A-Za-z]{0,3}$/.test(value))) {
                $('#nopol-error').show();
            } else {
                $('#nopol-error').hide();
            }
        });
    });
    </script>
</body>
</html>
