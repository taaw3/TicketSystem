<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Ticket System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        body{
            margin:0;
            background:#f4f6f9;
            font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:250px;
            height:100vh;
            background:#18212f;
            color:white;
        }

        .content{
            margin-left:250px;
            min-height:100vh;
        }

    </style>

</head>

<body>

@include('partials.sidebar')

<div class="content">

    @include('partials.topbar')

    <div class="container-fluid p-4">

        @yield('content')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<a href="/tickets">
    <i class="bi bi-ticket-perforated"></i>
    Tickets
</a>
</body>
</html>