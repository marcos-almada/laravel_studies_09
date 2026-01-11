<x-layouts.main-layout pageTitle="Esqueci minha senha">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="card p-5">
                    <p class="display-6 text-center">RECUPERAR SENHA</p>

                    <form action="{{ route('send_reset_password_link') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Indique o seu email</label>
                            <input type="email" class="form-control" id="email" name="email">
                            @error('email')
                                <div class="alert alert-danger text-center mt-3">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row mt-4">
                            <div class="col">
                                <div class="mb-3">
                                    <a href="{{ route('login') }}">Já sei a minha senha</a>
                                </div>
                            </div>
                            <div class="col text-end align-self-center">
                                <button type="submit" class="btn btn-primary px-5">RECUPERAR</button>
                            </div>
                        </div>

                    </form>

                    @if (session('server_message') || session('server_error'))
                        <div class="alert {{ session('server_message') ? 'alert-secondary' : 'alert-danger' }} mt-4 text-center">
                            {{ session('server_message') ?? session('server_error') }}
                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="btn btn-primary px-5 text-decoration-none">Voltar ao login</a>
                            </div>
                        </div>

                    @endif


                </div>
            </div>
        </div>
    </div>



</x-layouts.main-layout>
