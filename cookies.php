<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <script>alert("Selamat Datang...")</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .container_cookies {
            height: auto;
            width: 300px;
            background-color: white;
            border: 1px solid black;
            border-radius: 5px;
            padding-bottom: 20px;
            padding-top: 20px;
            text-align: center;
            padding-left: 10px;
            padding-right: 10px;
            margin-top: 120px;
            margin-left: 430px;
        }

        .container_cookies h1 {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            color: black;
            font-size: 20px;
        }

        .container_cookies p {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: black;
        }

        .container_cookies button {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            height: 40px;
            width: 250px;
            background-color: white;
            border: 1px solid black;
            border-radius: 5px;
        }

        .container_cookies button:hover {
            background-color: navy;
            border: none;
            color: white;
            transition: background-color 0.3s ease-in-out;
        }

        .container_cookies label {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: black;
        }

        .container_cookies input {
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <form method="post" action="index.php?menu=home">
        <nav class="navbar bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="cookies.php">
                    DMAINTENANCE
                </a>
            </div>
        </nav>

        <div class="container_cookies">
            <h1>Terima cookies kami!</h1>
            <p>Kami menggunakan cookies sesi untuk memastikan Anda tetap login selama sesi browsing.
                Cookies sesi ini akan secara otomatis dihapus ketika Anda menutup browser.
                Dengan terus menjelajah, Anda menyetujui penggunaan cookies sesi kami.</p>

            <button type="submit" name="btn_submit_cookies" onclick="submitCookies()">Lanjutkan</button><br>
            <input id="radio_cookies" type="radio" checked>
            <label for="radio_cookies">Menerima seluruh cookies</label>
        </div>
    </form>
</body>

</html>