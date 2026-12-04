<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel=" stylesheet" href="../assets/style.css">
    <title>Portal SPP Sekolah</title>
</head>

<body>
    <div class="flexible">
        <div id="container1">
            <p class="display-2" style="font-weight: 600;">Portal SPP Sekolah</p>
            <p class="display-5">Verifikasi laporan pembayaran dengan cepat dan akurat</p>
        </div>

        <div id="container2">

            <form action="GET">
                <h1>Selamat Datang di Bayar SPPKU</h1>
                <fieldset class="border-0 p-0 w-50">
                    <legend>
                        <h3>OTP:</h3>
                    </legend>
                    <input type="text" id="notelp" class="form-control form-control-lg" placeholder="0812345678" required>
                </fieldset>
               <!-- <button type="submit" id="lanjut" href='dashboard.php'>LANJUT</button> -->
                <a href="dashboard.php" class="btn btn-primary btn-lg" id="lanjut">LANJUT</a>
            </form>
        </div>
    </div>
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>