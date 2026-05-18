let editIndex = null;

function salvarCliente() {
  const nome = document.getElementById('nome').value;
  const empresa = document.getElementById('empresa').value;
  const cnpj = document.getElementById('cnpj').value;
  const cpf = document.getElementById('cpf').value;
  const email = document.getElementById('email').value;
  const telefone = document.getElementById('telefone').value;

  const tabela = document.getElementById('tabelaClientes');

  if (editIndex === null) {
    tabela.innerHTML += `
      <tr>
        <td>${nome}</td>
        <td>${empresa}</td>
        <td>${cnpj}</td>
        <td>${cpf}</td>
        <td>${email}</td>
        <td>${telefone}</td>
        <td class="text-center">
          <button class="btn btn-sm btn-primary me-1" onclick="editarCliente(this)">
            <i class="bi bi-pencil"></i>
          </button>
          <button class="btn btn-sm btn-danger" onclick="deletarCliente(this)">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>
    `;
  } else {
    const linha = tabela.rows[editIndex];
    linha.cells[0].innerText = nome;
    linha.cells[1].innerText = empresa;
    linha.cells[2].innerText = cnpj;
    linha.cells[3].innerText = cpf;
    linha.cells[4].innerText = email;
    linha.cells[5].innerText = telefone;

    editIndex = null;
  }

  document.getElementById('formCliente').reset();
  bootstrap.Modal.getInstance(document.getElementById('modalCliente')).hide();
}

function editarCliente(btn) {
  const linha = btn.closest('tr');
  const cells = linha.children;

  document.getElementById('nome').value = cells[0].innerText;
  document.getElementById('empresa').value = cells[1].innerText;
  document.getElementById('cnpj').value = cells[2].innerText;
  document.getElementById('cpf').value = cells[3].innerText;
  document.getElementById('email').value = cells[4].innerText;
  document.getElementById('telefone').value = cells[5].innerText;

  editIndex = linha.rowIndex - 1;

  new bootstrap.Modal(document.getElementById('modalCliente')).show();
}

function deletarCliente(btn) {
  if (confirm("Deseja excluir este cliente?")) {
    btn.closest('tr').remove();
  }
}