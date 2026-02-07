<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas | Mutiara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7efe5;
            color: #111;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        .content {
            max-width: 1100px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .text {
            flex: 1;
        }

        .text h1 {
            font-size: 64px;
            margin: 0;
            font-weight: 700;
        }

        .text h1 span {
            display: block;
        }

        .desc {
            margin-top: 30px;
            font-size: 18px;
            line-height: 1.8;
        }

        .desc p {
            margin: 6px 0;
        }

        .image {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .image img {
            width: 350px;
            max-width: 100%;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.18);
        }


        @media (max-width: 900px) {
            .content {
                flex-direction: column;
                text-align: center;
            }

            .text h1 {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="content">

        <div class="text">
            <h1>
                <span>Hello,</span>
                <span>saya Mutiara</span>
            </h1>

            <div class="desc">
                <p><strong>Nama</strong> : Mutiara Vania Anindya</p>
                <p><strong>NIM</strong> : E41242359</p>
                <p><strong>Project</strong> : Pengunggahan ke Platform GitHub</p>
                <p><strong>Workshop</strong> : Sistem Informasi Web Framework</p>
            </div>
        </div>

        <div class="image">
            <img src="{{ asset('img/welcome.png') }}" alt="Welcome Image">
        </div>

    </div>
</div>

</body>
</html>
