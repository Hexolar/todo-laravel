<h1>Reģistrēties</h1>

<form method="POST">
    @csrf
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    @endif
        
        <label>First name:<input name='first_name' required value={{old("first_name")}}> <br>
        <label>Last name:<input name='last_name' required value={{old("last_name")}}><br>
        <label>E-mail:<input name='email' type="email" required value={{old("email")}}><br>
        <label>Password:<input name='password' type="password" required><br>
        <label>Confirm password:<input name="password_confirmation" type="password" required><br>
    <button>Register</button>
</form>