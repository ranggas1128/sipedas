<!DOCTYPE html>
<html lang="en">
<head>
    <!-- (other head elements) -->
    <title>Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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

        div.container {
            background-color: #FAFAFA;
            width: 100%;
            max-width: 500px;
            font-size: 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 3px;
            outline: 0;
            padding: 7px;
            margin-bottom: 15px;
        }

        .btn-primary {
            width: 100%;
            padding: 7px;
            border: 1px solid #66FFB2;
            border-radius: 3px;
            background-color: #66FFB2;
            color: #000;
        }

        .btn-secondary {
            width: 100%;
            padding: 7px;
            border: 1px solid #000;
            border-radius: 3px;
            background-color: #000;
            color: #fff;
            margin-top: 10px;
        }

        .custom-select,
        .form-check-input {
            width: 100%;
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
        .error {
            border-color: #dc3545;
            background-color: #f8d7da;
        }
        .error-message {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label for="npm">Username</label>
                <input type="number" class="form-control" id="npm" name="npm" value="{{ old('npm') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button> <a href="{{ route('register.guest') }}">Belum punya akun? Daftar disini</a>
        </form>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
