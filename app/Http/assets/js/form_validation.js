// ===== UTIL =====
function aplicarFeedback(group, feedback, valido, msgOk, msgErro) {
    if (!group || !feedback) return;

    group.classList.toggle('input-valid', valido);
    group.classList.toggle('input-invalid', !valido);

    feedback.textContent = valido ? msgOk : msgErro;
    feedback.className = "feedback " + (valido ? "valid" : "invalid");
}

// ===== LOGIN =====
function initLoginValidation() {
    const email = document.getElementById('email');
    const senha = document.getElementById('senha');
    const btn = document.getElementById('btnLogin');

    if (!email || !senha || !btn) return;

    function validarEmail() {
        const group = document.getElementById('groupEmail');
        const feedback = document.getElementById('emailFeedback');

        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value);
        aplicarFeedback(group, feedback, ok, "Email válido", "Email inválido");
        return ok;
    }

    function validarSenha() {
        const group = document.getElementById('groupSenha');
        const feedback = document.getElementById('senhaFeedback');

        const ok = senha.value.length >= 6;
        aplicarFeedback(group, feedback, ok, "Senha válida", "Mín. 6 caracteres");
        return ok;
    }

    function validarForm() {
        btn.disabled = !(validarEmail() && validarSenha());
    }

    email.addEventListener('input', validarForm);
    senha.addEventListener('input', validarForm);
}

// ===== CHAMADO =====
function initChamadoValidation() {
    const nome = document.getElementById('nome');
    const email = document.getElementById('email');
    const cpf = document.getElementById('cpf');
    const titulo = document.getElementById('titulo');
    const btn = document.getElementById('btnEnviar');

    if (!nome || !email || !cpf || !titulo || !btn) return;

    function validarNome() {
        return nome.value.length >= 3;
    }

    function validarEmail() {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value);
    }

    function validarCPF() {
        return cpf.value.length === 14;
    }

    function validarTitulo() {
        return titulo.value.length >= 3;
    }

    function validarForm() {
        const vNome = validarNome();
        const vEmail = validarEmail();
        const vCpf = validarCPF();
        const vTitulo = validarTitulo();

        aplicarFeedback(groupNome, nomeFeedback, vNome, "Ok", "Mín. 3 caracteres");
        aplicarFeedback(groupEmail, emailFeedback, vEmail, "Email válido", "Email inválido");
        aplicarFeedback(groupCpf, cpfFeedback, vCpf, "CPF válido", "CPF incompleto");
        aplicarFeedback(groupTitulo, tituloFeedback, vTitulo, "Ok", "Mín. 3 caracteres");

        btn.disabled = !(vNome && vEmail && vCpf && vTitulo);
    }

    // máscara CPF segura
    cpf.addEventListener('input', () => {
        let v = cpf.value.replace(/\D/g, '');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        cpf.value = v;

        validarForm();
    });

    [nome, email, titulo].forEach(el => {
        el.addEventListener('input', validarForm);
    });
}

// ===== INIT GLOBAL =====
document.addEventListener('DOMContentLoaded', () => {
    initLoginValidation();
    initChamadoValidation();
});