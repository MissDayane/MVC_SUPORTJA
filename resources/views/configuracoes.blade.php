<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Histórico</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

       
    </head>
    <body>
        @php
            $params = "name={$user['name']}&email={$user['email']}";
        @endphp

        <header>
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4 shadow-sm">

                <a class="navbar-brand fw-bold" href="/dashboard?{{ $params }}">
                    <i class="bi bi-headset"></i> SuportJá
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
                    <ul class="navbar-nav align-items-center">

                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard?{{ $params }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/historico?{{ $params }}">
                                Histórico
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="/configuracoes?{{ $params }}">
                                Configurações
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/clientes?{{ $params }}">
                                Clientes
                            </a>
                        </li>

                        <li class="nav-item ms-3">
                            <a href="/login" class="btn btn-light btn-sm text-primary fw-semibold">
                                <i class="bi bi-box-arrow-left"></i> Voltar
                            </a>
                        </li>

                    </ul>
                </div>

            </nav>
        </header>

        <main class="container mt-4">

            <div class="row g-4">

                <!-- PERFIL -->
                <div class="col-md-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                    <h5 class="mb-3">
                        <i class="bi bi-person-circle"></i> Meu Perfil
                    </h5>

                    <form>

                        <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" placeholder="Seu nome">
                        </div>

                        <div class="mb-3">
                        <label class="form-label">Sobrenome</label>
                        <input type="text" class="form-control" placeholder="Seu sobrenome">
                        </div>

                        <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" class="form-control" placeholder="(00) 00000-0000">
                        </div>

                        <hr>

                        <h6>Alterar Senha</h6>

                        <div class="mb-2">
                        <input type="password" class="form-control" placeholder="Nova senha">
                        </div>

                        <div class="mb-3">
                        <input type="password" class="form-control" placeholder="Confirmar senha">
                        </div>

                        <button class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Salvar alterações
                        </button>

                    </form>

                    </div>
                </div>
                </div>

                <!-- SISTEMA -->
                <div class="col-md-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                    <h5 class="mb-3">
                        <i class="bi bi-gear"></i> Sistema
                    </h5>

                    <p class="mb-1"><strong>Versão:</strong> 1.0.0</p>

                    <p class="mb-2">
                        <a href="#" class="text-decoration-none">Termos de Uso</a> |
                        <a href="#" class="text-decoration-none">Política de Privacidade</a>
                    </p>

                    </div>
                </div>

                <!-- USUÁRIOS DO SISTEMA -->
                <div class="card shadow-sm">
                    <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                        <i class="bi bi-people"></i> Usuários do Sistema
                        </h5>

                        <button class="btn btn-success btn-sm">
                        <i class="bi bi-plus"></i> Novo Usuário
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Email</th>
                            <th class="text-center">Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                            <td>Admin Sistema</td>
                            <td>123.456.789-00</td>
                            <td>admin@email.com</td>
                            <td class="text-center">

                                <button class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-key"></i>
                                </button>

                                <button class="btn btn-sm btn-danger">
                                <i class="bi bi-person-x"></i>
                                </button>

                            </td>
                            </tr>

                            <tr>
                            <td>Suporte 01</td>
                            <td>987.654.321-00</td>
                            <td>suporte@email.com</td>
                            <td class="text-center">

                                <button class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-key"></i>
                                </button>

                                <button class="btn btn-sm btn-danger">
                                <i class="bi bi-person-x"></i>
                                </button>

                            </td>
                            </tr>

                        </tbody>

                        </table>
                    </div>

                    </div>
                </div>

                </div>

            </div>
        </main>

        <footer class="bg-light text-center py-3">
            <p>&copy; 2024 SuportJA. Todos os direitos reservados.</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>

