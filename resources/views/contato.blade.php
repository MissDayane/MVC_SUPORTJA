<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contato - SuporteJá</title>

<style>

:root {
    --primary: #2563eb;
    --primary-dark: #1e40af;
    --bg: #f8fafc;
    --text: #1e293b;
    --gray: #64748b;
    --white: #ffffff;
    --radius: 12px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: var(--bg);
    color: var(--text);
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: auto;
}

section {
    padding: 80px 0;
}

.header {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
}

.logo {
    font-weight: bold;
    color: var(--primary);
    text-decoration: none;
}

.nav-desktop a {
    margin: 0 10px;
    text-decoration: none;
    color: var(--text);
}

.btn {
    padding: 10px 18px;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: bold;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.hero-contato {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    text-align: center;
}

.hero-contato p {
    color: #e2e8f0;
}

.forms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.form-card {
    background: white;
    padding: 30px;
    border-radius: var(--radius);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

.form-card h3 {
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border-radius: var(--radius);
    border: 1px solid #cbd5e1;
}

textarea {
    resize: none;
    height: 100px;
}

.footer {
    background: #0f172a;
    color: #cbd5f5;
    padding: 40px 0;
}

.footer-grid {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-bottom {
    text-align: center;
    margin-top: 20px;
}

</style>
</head>

<body>

<header class="header">
    <div class="container">
        <a href="/" class="logo">SuporteJA</a>

        <nav class="nav-desktop">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('sobrenos') }}">Sobre Nós</a>
            <a href="{{ route('nossosclientes') }}">Clientes</a>
            <a href="{{ route('contato') }}">Contato</a>
        </nav>

        <a class="btn btn-primary" href="/login" target="_blank">Login</a>
    </div>
</header>

<section class="hero-contato">
    <div class="container">
        <h1>Fale Conosco</h1>
        <p>Entre em contato e seja um dos nossos clientes ou abra um chamado.</p>
    </div>
</section>

<section>
    <div class="container forms-grid">

        <!-- NOVOS CLIENTES -->
        <div class="form-card">
            <h3>Quero ser cliente</h3>
            <p style="margin-bottom:15px; color: var(--gray);">
                Preencha os dados e nossa equipe entrará em contato.
            </p>

            <form action="/contato/enviar" method="POST">
                <div class="form-group">
                    <input type="text" name="nome" placeholder="Nome completo" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <input type="text" name="empresa" placeholder="Empresa">
                </div>

                <div class="form-group">
                    <textarea name="mensagem" placeholder="Fale sobre sua necessidade"></textarea>
                </div>

                <button class="btn btn-primary" type="submit">Enviar</button>
            </form>
        </div>

        <!-- CLIENTE EXISTENTE -->
        <div class="form-card">
            <h3>Já sou cliente</h3>
            <p style="margin-bottom:15px; color: var(--gray);">
                Abra um chamado de suporte técnico.
            </p>

            <form action="/chamado/abrir" method="POST">
                <div class="form-group">
                    <input type="text" name="nome" placeholder="Nome" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email cadastrado" required>
                </div>

                <div class="form-group">
                    <input type="text" name="assunto" placeholder="Assunto do chamado" required>
                </div>

                <div class="form-group">
                    <textarea name="descricao" placeholder="Descreva o problema"></textarea>
                </div>

                <button class="btn btn-primary" type="submit">Abrir chamado</button>
            </form>
        </div>

    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <p>Soluções digitais de alta performance.</p>
            </div>
            <div>
                <p>📍 Maceió/AL</p>
                <p>📞 (82) 99999-9999</p>
            </div>
        </div>

        <div class="footer-bottom">
            © 2026 SuporteJA
        </div>
    </div>
</footer>

</body>
</html>