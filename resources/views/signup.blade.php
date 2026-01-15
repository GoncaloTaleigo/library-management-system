<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset("css/signup.css") }}">
</head>

<body>
    <x-header></x-header>
    
    <div class="signup-container">
        
        <h2>User Signup</h2>
        
        
        <form action="/signup" method="post">
            @csrf
            <h2>Signup Form</h2>
            
            <div class="form-element">
                
                <label for="fullName">Enter full name</label>
                <input type="text" name="fullName">
            </div>
            <div class="form-element">
                <label for="mobileNumber">Mobile Number</label>
                <input type="text" name="mobileNumber">
            </div>
            <div class="form-element">
                <label for="email">Enter email</label>
                <input type="email" name="email">
                
            </div>
            <div class="form-element">
                <label for="password">Enter password</label>
                <input type="password" name="password">
                
            </div>
            <div class="form-element">
                <label for="password_confirmation">Confirm password</label>
                <input type="password" name="password_confirmation">
                
            </div>
            
            <input type="submit" value="Register Now">
            
        </form>
        @if ($errors->any())
            <div style="color:red">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

</body>

</html>
