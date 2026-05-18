<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nossos Clientes - SuporteJá</title>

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

.hero-clientes {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    text-align: center;
}

.hero-clientes p {
    color: #e2e8f0;
}

.clientes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.cliente-card {
    background: white;
    padding: 25px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

.cliente-card img {
    width: 80px;
    margin-bottom: 15px;
}

.cliente-card h3 {
    margin-bottom: 10px;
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

<section class="hero-clientes">
    <div class="container">
        <h1>Nossos Clientes</h1>
        <p>Empresas que confiam na SuporteJá para otimizar seu suporte técnico.</p>
    </div>
</section>

<section>
    <div class="container clientes-grid">

        <div class="cliente-card">
            <img src="https://via.placeholder.com/80" alt="Cliente 1">
            <h3>Empresa Alpha</h3>
            <p>Gestão de suporte técnico eficiente.</p>
        </div>

        <div class="cliente-card">
            <img src="https://via.placeholder.com/80" alt="Cliente 2">
            <h3>Tech Solutions</h3>
            <p>Atendimento ágil e automatizado.</p>
        </div>

        <div class="cliente-card">
            <img src="https://via.placeholder.com/80" alt="Cliente 3">
            <h3>Inova Sistemas</h3>
            <p>Integração completa de chamados.</p>
        </div>

        <div class="cliente-card">
            <img src="https://via.placeholder.com/80" alt="Cliente 4">
            <h3>Digital Corp</h3>
            <p>Melhoria na experiência do cliente.</p>
        </div>

    </div>
</section>

<section>
    <div class="container" style="text-align:center; max-width:700px;">
        <h2>Por que nossos clientes confiam?</h2>
        <p style="margin-top:15px;">
            A SuporteJá oferece soluções rápidas, confiáveis e escaláveis,
            garantindo mais produtividade e satisfação no atendimento.
        </p>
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