<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #1e7229 0%, #2a9833 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center; 
        padding: 20px;
    }

    .header-content {
        display: flex;
        flex-direction: column;
        align-items: center; 
        text-align: center;
        color: #ffffff;
        width: 100%;
        max-width: 600px;
    }

    .logo-smk {
        width: 200px;
        height: auto; 
        margin-bottom: 20px; 
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.64)); 
    }

    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        line-height: 1.2;
    }

    h3 {
        font-size: 1.1rem;
        font-weight: 400;
        color: #e0e6ed;
        max-width: 100%;
        line-height: 1.5;
        padding: 0 10px;
    }

    h3:nth-of-type(2) {
        margin-bottom: 35px;
    }

    .btn-buka {
        display: inline-block;
        text-decoration: none;
        background-color: #0b6319;
        color: #ffffff;
        padding: 14px 45px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(132, 243, 68, 0.4);
        transition: all 0.3s ease;
    }

    .btn-buka:hover {
        background-color: #054708;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(89, 255, 67, 0.6);
    }

    .btn-buka:active {
        transform: translateY(-1px);
    }

    @media (max-width: 480px) {
        body {
            padding: 15px;
        }
        
        .logo-smk {
            width: 120px; 
            margin-bottom: 15px;
        }

        h1 {
            font-size: 1.8rem; 
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        h3 {
            font-size: 0.95rem; 
            line-height: 1.4;
        }

        h3:nth-of-type(2) {
            margin-bottom: 30px; 
        }

        .btn-buka {
            padding: 12px 35px; 
            font-size: 1rem;
        }
    }
    </style>
</head>
<body>
    <div class="header-content">
        <img src="logo.png" alt="Logo SMK Riyadhul Ulum" class="logo-smk">
        <h1>SMK RIYADHUL ULUM</h1>
        <h3>Membangun generasi yang kreatif</h3>
        <h3>dan memiliki 29 karakter</h3>
        <a href="formulir pendaftaran.php" class="btn-buka">Daftar</a>
    </div>
</body>
</html>