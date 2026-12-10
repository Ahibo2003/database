<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register new user</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @if ($errors->any())
    <div style="background: #ff4d4d; color: white; padding: 15px; border-radius: 10px; max-width: 400px;">
        @foreach ($errors->all() as $error)
            <p style="margin: 5px 0;">⚠️ {{ $error }}</p>
        @endforeach
    </div>
@endif


    <form action="/save-user" method="POST" enctype="multipart/form-data">
        @csrf 
        <h2>create a profile</h2>
        <input type="text" name="name" placeholder="name" required>
        <input type="email" name="email" placeholder="enter your email" required>
        <input type="password" name="password" placeholder="enter your password" required>
        <textarea name="bio" placeholder="about you"></textarea>
        <input type="file" name="avatar" accept="image/*"><br>
        <button type="submit">save</button>
    </form>

</body>
</html>
