<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            margin:0;
            font-family: Arial;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#667eea,#764ba2);
        }
        .card{
            background:#fff;
            padding:40px;
            width:350px;
            border-radius:10px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }
        h2{text-align:center;margin-bottom:25px;}
        input{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border-radius:6px;
            border:1px solid #ccc;
            box-sizing: border-box; /* Ensures padding doesn't break width */
        }
        button{
            width:100%;
            padding:10px;
            border:none;
            background:#667eea;
            color:white;
            border-radius:6px;
            cursor:pointer;
        }
        button:hover{background:#5a67d8;}
        .error-container{
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Login</h2>

    @if($errors->any())
        <div class="error-container">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
