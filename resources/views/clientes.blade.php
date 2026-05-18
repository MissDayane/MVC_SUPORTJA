<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Clientes</title>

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
                            <a class="nav-link" href="/configuracoes?{{ $params }}">
                                Configurações
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link  active" href="/clientes?{{ $params }}">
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

            <div class="card shadow-sm">
                <div class="card-body">

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0"><i class="bi bi-people"></i> Clientes</h4>

                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalCliente">
                    <i class="bi bi-plus"></i> Novo Cliente
                    </button>
                </div>

                <!-- TABELA -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                        <th>Nome</th>
                        <th>Empresa</th>
                        <th>CNPJ</th>
                        <th>CPF</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th class="text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody id="tabelaClientes">

                        <tr>
                        <td>Maria Silva</td>
                        <td>Tech Solutions</td>
                        <td>12.345.678/0001-90</td>
                        <td>123.456.789-00</td>
                        <td>maria@email.com</td>
                        <td>(11) 99999-0000</td>
                        <td class="text-center">

                            <button class="btn btn-sm btn-primary me-1" onclick="editarCliente(this)">
                            <i class="bi bi-pencil"></i>
                            </button>

                            <button class="btn btn-sm btn-danger" onclick="deletarCliente(this)">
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

        <div class="modal fade" id="modalCliente">
            <div class="modal-dialog">
                <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Cliente</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form id="formCliente">

                    <input type="hidden" id="indexCliente">

                    <div class="mb-2">
                        <input type="text" id="nome" class="form-control" placeholder="Nome">
                    </div>

                    <div class="mb-2">
                        <input type="text" id="empresa" class="form-control" placeholder="Empresa Parceira">
                    </div>

                    <div class="mb-2">
                        <input type="text" id="cnpj" class="form-control" placeholder="CNPJ">
                    </div>

                    <div class="mb-2">
                        <input type="text" id="cpf" class="form-control" placeholder="CPF">
                    </div>

                    <div class="mb-2">
                        <input type="email" id="email" class="form-control" placeholder="Email">
                    </div>

                    <div class="mb-2">
                        <input type="text" id="telefone" class="form-control" placeholder="Telefone">
                    </div>

                    </form>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="salvarCliente()">Salvar</button>
                </div>

                </div>
            </div>
        </div>



        <footer class="bg-light text-center py-3">
            <p>&copy; 2024 SuportJA. Todos os direitos reservados.</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>

