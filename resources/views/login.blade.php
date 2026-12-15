@if ($errors->any())
    <ul style="color: red">
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

@if (session('erro'))
    <p style="color: red">{{ session('erro') }}</p>
@endif

<form action="{{ route('login.store') }}" method="post">
    @csrf
    <label>E-mail</label>
    <input type="email" name="email" value="{{ old('email') }}">

    <label>Senha</label>
    <input type="password" name="password">

    <button type="submit">Entrar</button>
</form>