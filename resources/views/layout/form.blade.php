<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f7fa;
            margin: 0;
        }
        header {
            background: burlywood;
            color: white;
            padding: 15px 20px;
            text-align: center;
            font-size: 20px;
        }
        .form-container {
            max-width: 500px;
            background: white;
            padding: 25px;
            margin: 40px auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: rgb(47, 177, 199);
        }
        .form-container input,
        .form-container textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            background: burlywood;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .form-container button:hover {
            background: burlywood;
        }
        .form-container img {
            display: block;
            margin: 0 auto 15px auto;
            max-width: 80px;
        }
        .alert {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<header>
    <i class="fa-solid fa-utensils"></i> Recipe Dashboard
</header>

<div class="form-container">
    @yield('form')
</div>
</body>
</html>
