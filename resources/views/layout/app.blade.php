
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #898e89;
        }

        header {
            background: #24e1df;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .logo {
            font-size: 18px;
            font-weight: bold;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: black;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            padding: 17px 0;
        }

        nav a:hover,
        nav a.active {
            border-bottom: 2px solid black;
        }

        main {
            min-height: calc(100vh - 50px);
            background: #898e89;
            padding: 25px;
        }

        .container {
            width: 90%;
            margin: auto;
            min-height: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .content {
            background: #eeeeee;
            padding: 25px;
            border-radius: 5px;
        }

        .content h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .content p {
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 12px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eeeeee;
        }

        .logout {
            background: #e74c3c;
            border: none;
            padding: 8px 12px;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        @media(max-width: 600px) {
            header {
                height: auto;
                padding: 12px;
                flex-wrap: wrap;
                gap: 12px;
            }

            nav {
                gap: 12px;
                flex-wrap: wrap;
            }

            main {
                padding: 15px 5px;
            }

            .container {
                width: 100%;
            }

            .content {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">
        🏫 SMKN 4
    </div>

    <nav>
        <a href="/dashboard"
           class="{{ request()->is('dashboard') ? 'active' : '' }}">
            DASHBOARD
        </a>

        <a href="/guru"
           class="{{ request()->is('guru') ? 'active' : '' }}">
            DATA GURU
        </a>

        <a href="/about"
           class="{{ request()->is('about') ? 'active' : '' }}">
            ABOUT
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">LOGOUT</button>
        </form>
    </nav>

</header>

<main>
    <div class="container">
        @yield('content')
    </div>
</main>

</body>
</html>
