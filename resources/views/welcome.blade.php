<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEBPARKIR</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(#5ebde6, #59F779);
            font-family: 'Montserrat', sans-serif;
        }

        .container {
            background-color: #FAFAFA;
            width: 90%;
            max-width: 500px;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            color: #333; /* Changed heading color */
        }

        .btn-container {
            margin-top: 20px;
        }

        .btn {
            width: 200px;
            margin-bottom: 10px;
        }

        .btn-primary {
            background-color: #66FFB2;
            border: 1px solid #66FFB2;
            color: #000;
        }

        .btn-primary:hover {
            background-color: #59F779;
            border-color: #59F779;
        }

        .btn-success {
            background-color: #59F779;
            border: 1px solid #59F779;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #52d46a;
            border-color: #52d46a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>WEBPARKIR</h1>
        <div class="btn-container">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
            <a href="{{ route('register.guest') }}" class="btn btn-success btn-lg">Register</a>
        </div>
    </div>
</body>
</html>
