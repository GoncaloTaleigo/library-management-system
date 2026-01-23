<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bookListing.css') }}">
    <title>Document</title>
</head>

<body>
    <x-header></x-header>

    <h1>Issued books</h1>

    <div class="book-content">

        <div class="book-content__list">

            @foreach ($booksList as $book)
                <div class="book-content__card col">
                    <p>{{ $book->author }}</p>
                    <p>{{ $book->book_name }}</p>
                    <p>{{ $book->image }}</p>
                    <p>{{ $book->ISBN_number }}</p>
                    <p>{{ $book->quantity }}</p>
                    <p>{{ $book->avaiable_quantity }}</p>


                </div>
            @endforeach

        </div>
    </div>


</body>

</html>
