<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sobre Nós - SuporteJá</title>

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

.hero-about {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    text-align: center;
}

.hero-about p {
    color: #e2e8f0;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.service-card {
    background: white;
    padding: 30px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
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

.about-content {
    max-width: 800px;
    margin: auto;
    text-align: center;
}

.about-content p {
    margin-top: 15px;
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

<section class="hero-about">
    <div class="container">
        <h1>Sobre a SuporteJá</h1>
        <p>Transformamos suporte técnico em uma experiência rápida e eficiente.</p>
    </div>
</section>

<section>
    <div class="container about-content">
        <h2>Nossa História</h2>
        <p>
            A SuporteJá nasceu com o objetivo de facilitar o atendimento técnico,
            conectando empresas e clientes de forma ágil.
        </p>
    </div>
</section>

<section>
    <div class="container services-grid">

        <div class="service-card">
            <h3>Missão</h3>
            <p>Oferecer suporte eficiente.</p>
        </div>

        <div class="service-card">
            <h3>Visão</h3>
            <p>Ser referência no Brasil.</p>
        </div>

        <div class="service-card">
            <h3>Valores</h3>
            <p>Inovação e transparência.</p>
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