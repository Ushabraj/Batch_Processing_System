<!DOCTYPE html>
<html>
<head>
    <title>Deployment</title>
    <style>
        body {
            font-family: system-ui;
            background: #f6f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            color: #22c55e;
            margin-bottom: 10px;
        }

        p {
            color: #555;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: #ff2d20;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="card">
    <h1> Deployed Successfully</h1>
    <p>Your Laravel application is running in production-ready mode.</p>

    <a href="{{ route('home') }}">← Back to Home</a>
</div>

</body>
</html>
