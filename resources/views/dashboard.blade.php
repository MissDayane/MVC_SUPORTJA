<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 16px;
        }

        .table thead {
            font-size: 14px;
        }

        .table td {
            vertical-align: middle;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-sm {
            border-radius: 8px;
        }
    </style>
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
                        <a class="nav-link active" href="/dashboard?{{ $params }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/historico?{{ $params }}">
                            Histórico
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/configuracoes?{{ $params }}">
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

    <main class="container mt-5">

        @if(isset($user))
            <div class="alert alert-info">
                Bem-vindo, <strong>{{ $user['name'] }}</strong> ({{ $user['email'] }})
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Chamados</h4>
                        <button class="btn btn-success btn-sm" onclick="toggleForm()">
                        <i class="bi bi-plus"></i> Novo Chamado
                        </button>
                </div>

                <div id="formChamado" class="card mt-3 p-3" style="display:none;">

                    <h5>Novo Chamado</h5>

                    <form method="POST" action="/chamados/store">
                        @csrf

                        <div class="mb-2">
                            <label>Título</label>
                            <input type="text" name="titulo" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Descrição</label>
                            <textarea name="descricao" class="form-control"></textarea>
                        </div>

                        <button class="btn btn-primary btn-sm">Salvar</button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="toggleForm()">Cancelar</button>

                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Título</th>
                                <th>Nome</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Descrição</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Erro no sistema</td>
                                <td>João Silva</td>
                                <td>25/02/2026</td>
                                <td>
                                    <span class="badge bg-warning text-dark">Em espera</span>
                                </td>
                                <td>Não consigo acessar o painel...</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary me-1">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </main>

    <footer class="bg-light text-center py-3">
        <p>&copy; 2026 SuportJA. Todos os direitos reservados.</p>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleForm() {
    const form = document.getElementById('formChamado');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>
</body>
</html>