@extends('main')
@section('titulo', 'Login - PetShop Amigo Fiel')
@section('conteudo')
    <div class="row justify-content-center mt-4">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Entrar no Sistema</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('login.post') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="user" class="form-label">Usuário</label>
                            <input type="text" name="user" id="user" class="form-control"
                                value="{{ old('user') }}" placeholder="Usuário ou e-mail" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Senha</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
