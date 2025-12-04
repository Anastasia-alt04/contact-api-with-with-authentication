<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Register</h1>
    <form id="registerForm">
        <label>Name:</label><br>
        <input type="text" id="name" required><br>
        <label>Email:</label><br>
        <input type="email" id="email" required><br>
        <label>Password:</label><br>
        <input type="password" id="password" required><br>
        <label>Confirm Password:</label><br>
        <input type="password" id="password_confirmation" required><br><br>
        <button type="submit">Register</button>
    </form>

    <script>
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const password_confirmation = document.getElementById('password_confirmation').value;

        // paimame CSRF token iš meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const res = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name, email, password, password_confirmation }),
                credentials: 'same-origin' // svarbu, kad siųstų session cookie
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
