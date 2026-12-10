<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register new user</title>
<style>
    * {
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: rgb(0, 0, 0);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 40px;
  padding: 40px 20px;
  min-height: 100vh;
  margin: 0;
}
    @if ($errors->any())
    <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


form {
  display: flex;
  flex-direction: column;
  font-family: inherit;
  gap: 15px;
  width: 100%;
  max-width: 400px;
  padding: 2em;
  background-color: #0a192f;
  border-radius: 20px;
  border: 1px solid rgba(100, 255, 218, 0.15);
  box-shadow: 0 0 0 rgba(100, 255, 218, 0);
  transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.4s ease;
}

form:hover,
form:focus-within {
  border-color: #ff6464;
  box-shadow: 0 0 25px rgb(255, 100, 100);
  transform: translateY(-3px);
}

h2 {
  color: rgb(227, 10, 10);
  margin: 0 0 10px 0;
  text-align: center;
}

input,
textarea {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid #233554;
  border-radius: 8px;
  outline: none;
  width: 100%;
  color: #ccd6f6;
  padding: 0.8em 1em;
  font-family: inherit;
}

textarea {
  resize: vertical;
  min-height: 80px;
}

input:focus,
textarea:focus {
  border-color: #ff6464;
}

button {
  cursor: pointer;
  margin-top: 0.5em;
  padding: 1em;
  border-radius: 10px;
  border: none;
  background-color: transparent;
  color: #ff6464;
  font-weight: bold;
  outline: 1px solid #ff6464;
  transition: all ease-in-out 0.3s;
}

button:hover {
  background-color: #ff6464;
  color: #000;
  box-shadow: inset 2px 5px 10px rgb(5, 5, 5);
}

/* تنسيق إطار حقل رفع الملف بالكامل */
input[type="file"] {
  background: rgba(255, 255, 255, 0.05);
  border: 1px dashed #233554;
  border-radius: 8px;
  padding: 0.6em;
  color: #8892b0;
  cursor: pointer;
  transition: border-color 0.3s ease;
}

input[type="file"]:hover {
  border-color: #ff6464;
}

/* تنسيق زر "Choose File" الداخلي */
input[type="file"]::file-selector-button {
  background-color: transparent;
  color: #f55e5e;
  border: 1px solid #ff6464;
  border-radius: 6px;
  padding: 0.5em 1em;
  margin-right: 1em;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
  background-color: #940303;
  color: #0a192f;
}

/* شبكة عرض بطاقات المستخدمين تحت الفورم */
.profiles-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  width: 100%;
  max-width: 900px;
}

/* تصميم بطاقة كل مستخدم */
.user-profile {
  background-color: #0a192f;
  border: 1px solid rgba(100, 255, 218, 0.2);
  border-radius: 16px;
  padding: 25px 20px;
  width: 260px;
  text-align: center;
  transition: border-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.user-profile:hover {
  border-color: #ff6464;
  transform: translateY(-5px);
  box-shadow: 0 0 20px rgba(100, 255, 218, 0.25);
}

/* الصورة الشخصية دائرية ومضبوطة */
.user-profile img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #be0101;
  margin-bottom: 12px;
}

.user-profile h3 {
  color: #f70404;
  margin: 8px 0;
  font-size: 1.2rem;
}

.user-profile p {
  color: #ccd6f6;
  font-size: 0.9rem;
  margin: 6px 0;
  line-height: 1.4;
  word-wrap: break-word;
}
</style>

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
