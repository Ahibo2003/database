<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profiles</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <h2>Registered Profiles</h2>

    <div class="profiles-grid">
        @foreach($users as $user)
            <div class="user-profile">
                @if($user->profile?->avatar)
                    <img src="{{ asset('storage/' . $user->profile->avatar) }}" alt="Avatar">
                @endif
                <h3>{{ $user->name }}</h3>
                <p>Email: {{ $user->email }}</p>
                <p>Bio: {{ $user->profile?->bio }}</p>
            </div>
        @endforeach
    </div>

    <!-- زر أنيق للعودة وإضافة مستخدم جديد -->
    <a href="/" style="color: #64ffda; text-decoration: none; border: 1px solid #64ffda; padding: 10px 20px; border-radius: 8px;">
        + Add New User
    </a>

</body>
</html>
