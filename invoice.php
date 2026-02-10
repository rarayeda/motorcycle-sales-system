<?php
session_start();

// Retrieve the booking data from the session
$data_booking = isset($_SESSION['data_booking']) ? $_SESSION['data_booking'] : array();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
</head>

<body>
    <div class="container" style="border: 1px solid black; margin:50px; padding:20px;">
        <h2 style="margin-left: 500px;">INVOICE</h2>
        <table>
            <tr>
                <td>
                    <label for="no">No:</label>
                </td>
                <td>
                    <!-- Display the booking number -->
                    <input type="text" name="no" id="" value="<?= isset($data_booking['no_pembayaran']) ? $data_booking['no_pembayaran'] : '' ?>">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="nama">Nama:</label>
                </td>
                <td>
                    <!-- Display the customer's name -->
                    <input type="text" name="nama" id="" value="<?= isset($data_booking['nama']) ? $data_booking['nama'] : '' ?>">
                </td>
            </tr>
        </table>
        <table border="1">
            <tr>
                <td>Tipe</td>
                <td>Harga</td>
                <td>Warna</td>
                <td>Harga Warna</td>
            </tr>
            <tr>
                <!-- Display other booking details -->
                <td><?= isset($data_booking['type_product']) ? $data_booking['type_product'] : '' ?></td>
                <td><?= isset($data_booking['harga']) ? $data_booking['harga'] : '' ?></td>
                <td><?= isset($data_booking['warna']) ? $data_booking['warna'] : '' ?></td>
                <td><?= isset($data_booking['warnaharga']) ? $data_booking['warnaharga'] : '' ?></td>
            </tr>
        </table>
    </div>
</body>

</html>