<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel 12</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: #f6f7fb;
            color: #111;
        }

        .container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 20px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 52px;
            color: #ff2d20;
            margin: 0;
        }

        .header p {
            font-size: 18px;
            color: #555;
            margin-top: 10px;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        /* Card */
        .card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-top: 0;
            color: #222;
        }

        .card p {
            color: #666;
            font-size: 15px;
            line-height: 1.5;
        }

        /* Arrow list */
        .list {
            margin-top: 10px;
        }

        .item {
            margin: 8px 0;
            color: #444;
        }

        .arrow {
            color: #ff2d20;
            margin-right: 6px;
            font-weight: bold;
        }

        /* Button */
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 16px;
            background: #ff2d20;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e32218;
            transform: scale(1.05);
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 50px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h1>Laravel 12</h1>
        <p>Let’s get started with a modern, powerful PHP framework </p>
    </div>

    <!-- GRID -->
    <div class="grid">

        <!-- Documentation -->
        <div class="card">
            <h3> Documentation</h3>
            <p>Laravel has rich documentation to help you build applications faster.</p>
            <div class="list">
                <div class="item"><span class="arrow">➤</span> Learn routing, controllers, and MVC</div>
                <div class="item"><span class="arrow">➤</span> Explore database & Eloquent ORM</div>
            </div>

            <a href="https://laravel.com/docs" target="_blank" class="btn">
                Read Docs
            </a>
        </div>

        <!-- Laracasts -->
        <div class="card">
            <h3> Laracasts</h3>
            <p>Watch high-quality video tutorials and become a Laravel expert.</p>

            <div class="list">
                <div class="item"><span class="arrow">➤</span> Beginner to advanced courses</div>
                <div class="item"><span class="arrow">➤</span> Real-world project tutorials</div>
            </div>

            <a href="https://laracasts.com" target="_blank" class="btn">
                Watch Videos
            </a>
        </div>

        <!-- Deploy -->
        <div class="card">
            <h3> Deployment</h3>
            <p>Deploy your Laravel application to make it live on the internet.</p>

            <div class="list">
                <div class="item"><span class="arrow">➤</span> Local → Production setup</div>
                <div class="item"><span class="arrow">➤</span> Hosting & server deployment</div>
            </div>

            <a href="/deploy" class="btn">
                Deploy Now
            </a>


        </div>
<a href="{{ route('login') }}">Login</a>
<a href="{{ route('register') }}">Register</a>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Built with Laravel  | Professional UI for Project Demo
    </div>

</div>

</body>
</html>
