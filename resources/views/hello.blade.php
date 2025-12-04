<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hello World</title>
</head>
<body>
    <h1>Hello, world! 🎉</h1>
    <p id="user"></p>
    <button id="logoutBtn">Logout</button>

    <script>
    async function loadUser() {
        // check if there is a token
        const token = localStorage.getItem('token');
        if (!token) {
            return window.location.href = '/login';
        }

        let res;
        try {
            res = await fetch('/api/user', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            })
        } catch (e) {
            return window.location.href = '/login';
        }

        // check response status
        if (!res.ok) {
            return window.location.href = '/login';

            /*console.error("NOT OK:", res.status);
            document.body.innerHTML += "<p style='color:red'>API USER ERROR: " + res.status + "</p>";
            return; // don't redirect*/
        }

        // try to parse JSON
        let data;
        try {
            data = await res.json();
        } catch (e) {
            return window.location.href = '/login';
        }

        // display the name
            document.getElementById('user').innerText = `Logged in as: ${data.name} (${data.email})`;
    }

    document.getElementById('logoutBtn').addEventListener('click', async () => {
        const token = localStorage.getItem('token');
        await fetch('/api/logout', {
            method: 'POST',
            headers: { 'Authorization': 'Bearer ' + token, 
                        'Accept': 'application/json' 
            }
        });
        localStorage.removeItem('token');
        window.location.href = '/login';
    });

    loadUser();
    </script>
</body>
</html>
