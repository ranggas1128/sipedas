<!DOCTYPE html>
<html>
<head>
    <title>Generate Barcode</title>
</head>
<body>
    <?php
    // Generate a 6-digit random number
    $random_number = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    ?>
    <form action="{{ route('generate.barcode') }}" method="post">
        @csrf
        <label for="number">Random Number:</label>
        <input type="text" id="number" name="number" value="<?php echo $random_number; ?>" readonly>
        <input type="hidden" name="random_number" value="<?php echo $random_number; ?>">
        <input type="submit" value="Generate Barcode">
    </form>
</body>
</html>
