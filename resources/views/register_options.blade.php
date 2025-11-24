<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Options</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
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
    margin-bottom: 20px; /* Added margin for better spacing */
}

.container {
    background-color: #FAFAFA;
    width: 100%;
    max-width: 500px;
    font-size: 15px;
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 40px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.btn {
    width: 100%; /* Adjust button width as needed */
    display: block; /* Display buttons as block elements */
    margin-bottom: 10px; /* Add margin between buttons */
}

.btn-success {
    background-color: #66FFB2; /* Change button color */
    border-color: #66FFB2;
    color: #000; /* Change text color */
}

.btn-success:hover {
    background-color: #59F779; /* Change hover color */
    border-color: #59F779;
    color: #000; /* Change text color */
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
.small-text {
    font-size: 12px; /* Decrease font size */
    color: grey; /* Change text color */
    font-style: italic; /* Make italic */
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrasi</h1>
        <h1>Website Parkir SIPEDAS</h1>
        <div class="btn-container">
            <a href="{{ route('register.guest') }}" class="btn btn-success btn-lg">Umum</a> <!-- Added link to register_guest -->
        </div>
        <small class="small-text">* Mahasiswa tidak perlu registrasi, silahkan cek email UPN anda untuk melihat username dan password anda</small>
    </div>
</body>
</html>
