<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
</head>
<body>

    @auth
        <div class="logoutContainer">
            <form action="/logout" method="POST">
                @csrf
                <button>Log out</button>
            </form>
        </div>
    @else
        <div class="regContainer">
        
            <h2>Register</h2>

            <form action="/register" method="POST">
                @csrf
                <input name="name" type="text" placeholder="name">
                <input name="email" type="text" placeholder="email">
                <input name="password" type="password" placeholder="password">
                <button>Register</button>
            </form>
        </div>

        <div class="loginContainer">
        
            <h2>Login</h2>

            <form action="/login" method="POST">
                @csrf
                <input name="loginName" type="text" placeholder="name">
                <input name="loginPassword" type="password" placeholder="password">
                <button type="submit">Log in</button>
            </form>
        </div>
    @endauth
    

    
</body>
</html>