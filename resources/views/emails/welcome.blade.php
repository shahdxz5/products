<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif;">
    <h2>Welcome, {{ $user->name }}!</h2>
    <p>Your account has been created </p>
    <p>You can now log in with this email address: {{ $user->email }}</p>
    <p>Thanks for visiting us</p>
</body>
</html>
