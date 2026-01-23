<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    @if (session('success'))
        <div style="color:green">
            {{ session('success') }}
        </div>
    @endif

    <x-header></x-header>

    <h1>User dashboard</h1>

    <div class="dashboard-container">
        <div>
            <a href="{{ route('issuedBooks') }}">
               Books list
            </a>
        </div>
        <div>Books not returned yet</div>
        <div>Total issued books</div>
    </div>


</body>

</html>
