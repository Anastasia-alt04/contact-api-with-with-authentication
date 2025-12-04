<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Login</h1>
    <form id="loginForm">
        <label>Email:</label><br>
        <input type="email" id="email" required><br>
        <label>Password:</label><br>
        <input type="password" id="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="/register">Register</a></p>

    <script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const res = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email, password }),
                credentials: 'same-origin'
            });

            const data = await res.json();

            if (res.ok && data.token) {
                localStorage.setItem('token', data.token);
                window.location.href = '/hello';
            } else {
                let message = '';
                if (data.errors) {
                    for (const field in data.errors) {
                        message += `${field}: ${data.errors[field].join(', ')}\n`;
                    }
                } else if (data.message) {
                    message = data.message;
                } else {
                    message = 'Login failed!';
                }
                alert(message);
            }
        } catch (err) {
            alert('Something went wrong. Try again.');
            console.error(err);
        }
    });
    </script>
</body>
</html>
