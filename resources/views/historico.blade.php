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
                        <a class="nav-link  active" href="/historico?{{ $params }}">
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

    <main class="container mt-4">

            <div class="card mb-4 p-3 shadow-sm">
                <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" placeholder="Título ou nome">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                    <option>Todos</option>
                    <option>Em espera</option>
                    <option>Em andamento</option>
                    <option>Resolvido</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Data início</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Data fim</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>

                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">

                <h5 class="mb-3">Histórico de Chamados</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Cliente</th>
                        <th>Abertura</th>
                        <th>Fechamento</th>
                        <th>Status</th>
                        <th class="text-center">Ação</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                        <td>#1023</td>
                        <td>Erro no login</td>
                        <td>Maria Souza</td>
                        <td>20/02/2026</td>
                        <td>21/02/2026</td>
                        <td><span class="badge bg-success-subtle text-success">Resolvido</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                            </button>
                        </td>
                        </tr>

                        <tr>
                        <td>#1024</td>
                        <td>Bug no sistema</td>
                        <td>João Silva</td>
                        <td>22/02/2026</td>
                        <td>-</td>
                        <td><span class="badge bg-warning-subtle text-warning">Em espera</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                            </button>
                        </td>
                        </tr>

                        <tr>
                        <td>#1025</td>
                        <td>Erro no cadastro</td>
                        <td>Ana Lima</td>
                        <td>23/02/2026</td>
                        <td>-</td>
                        <td><span class="badge bg-info-subtle text-info">Em andamento</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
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
            <p>&copy; 2024 SuportJA. Todos os direitos reservados.</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>

