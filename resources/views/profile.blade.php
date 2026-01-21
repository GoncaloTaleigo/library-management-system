<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <x-header></x-header>

    <h2>My Profile</h2>
        
        
        <form action="/update" method="post">
            @csrf
            <h2>My Profile</h2>
            
            <div class="form-element">
                
                <label for="">Student ID</label>
           
            </div>
            <div class="form-element">
                <label for="">Reg date</label>
                <span>{{ $user->created_at }}</span>
              

            </div>
            <div class="form-element">
                <label for="">Profile status</label>
            </div>
            <div class="form-element">
                <label for="full_name">Full name</label>
                <input type="text" name="full_name" value="{{ $user->full_name }}">
            </div>
            <div class="form-element">
                <label for="mobile_number">Mobile Number</label>
               <input type="text" name="mobile_number" value="{{ $user->mobile_number }}">
            </div>
            <div class="form-element">
                <label for="email">Enter email</label>
                <input type="email" name="email" value="{{ $user->email }}" disabled id="">
            </div>
       
            
            <input type="submit" value="Update now">
            
        </form>
    
</body>
</html>