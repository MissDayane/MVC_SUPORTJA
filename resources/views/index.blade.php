<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte Já</title>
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
        line-height: 1.6;
        }

        .container {
        width: 90%;
        max-width: 1100px;
        margin: auto;
        }

        h1 {
        font-size: 2.8rem;
        font-weight: 700;
        }

        h2 {
        font-size: 2rem;
        margin-bottom: 10px;
        }

        p {
        font-size: 1rem;
        color: var(--gray);
        }

        section {
        padding: 80px 0;
        }

        .header {
        background: var(--white);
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
        font-size: 1.4rem;
        color: var(--primary);
        text-decoration: none;
        }

        .nav-desktop a {
        margin: 0 10px;
        text-decoration: none;
        color: var(--text);
        font-weight: 500;
        transition: 0.2s;
        }

        .nav-desktop a:hover {
        color: var(--primary);
        }

        .btn {
        padding: 10px 18px;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        cursor: pointer;
        }

        .btn-primary {
        background: var(--primary);
        color: white;
        border: none;
        transition: all 0.3s ease;
        }

        .btn-primary:hover {
        background: var(--primary-dark);
        transform: scale(1.03);
        }

        .hero {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        color: white;
        text-align: center;
        }

        .hero-container {
        max-width: 700px;
        margin: auto;
        }

        .badge {
        background: rgba(255,255,255,0.2);
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        }

        .hero h1 {
        margin: 15px 0;
        }

        .hero p {
        color: #e2e8f0;
        }

        .services-header {
        text-align: center;
        margin-bottom: 40px;
        }

        .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        }

        .service-card {
        background: var(--white);
        padding: 30px 25px;
        border-radius: var(--radius);
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .service-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        }

        .contact-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
        max-width: 600px;
        margin: auto;
        }

        .contact-form input,
        .contact-form select,
        .contact-form textarea {
        width: 100%;
        padding: 12px;
        border-radius: var(--radius);
        border: 1px solid #e2e8f0;
        outline: none;
        font-size: 14px;
        background: var(--white);
        transition: 0.2s;
        }

        .contact-form textarea {
        resize: vertical;
        }

        .contact-form input:focus,
        .contact-form select:focus,
        .contact-form textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        transform: scale(1.01);
        }

        .faq-item {
        background: var(--white);
        padding: 20px;
        border-radius: var(--radius);
        margin-bottom: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }

        .faq-item h3 {
        margin-bottom: 8px;
        }

        .footer {
        background: #0f172a;
        color: #cbd5f5;
        padding: 40px 0 20px;
        }

        .footer-grid {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        }

        .footer img {
        width: 120px;
        margin-bottom: 10px;
        }

        .footer h4 {
        margin-bottom: 10px;
        }

        .footer-bottom {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #94a3b8;
        }

    </style>
</head>

<body>
  <header class="header">
        <div class="container">

            <a href="../index.html" class="logo">
                SuporteJA
            </a>

            <nav class="nav-desktop">
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('sobrenos') }}">Sobre Nós</a>
                <a href="{{ route('nossosclientes') }}">Clientes</a>
                <a href="{{ route('contato') }}">Contato</a>
            </nav>

            <div class="actions-desktop">
                <a class="btn btn-primary" href="./login" target="_blank">
                    Login
                </a>
            </div>

        </div>
    </header>

    <section class="hero">
        <div class="container hero-container">
            <div class="hero-text">
                <span class="badge">Central de Suporte</span>

                <h1>
                    Como podemos te ajudar?
                </h1>

                <p>
                    Nosso time está pronto para oferecer suporte técnico rápido e eficiente.
                </p>
            </div>
        </div>
    </section>

    <section class="services">
        <div class="container">

            <div class="services-header">
                <h2>Canais de Atendimento</h2>
                <p>Escolha a melhor forma de falar conosco.</p>
            </div>

            <div class="services-grid">

                <div class="service-card">
                    <div class="service-icon">💬</div>
                    <h3>Chat Online</h3>
                    <p>Atendimento em tempo real para dúvidas rápidas.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">📧</div>
                    <h3>Email</h3>
                    <p>Envie sua solicitação e retornaremos o mais breve possível.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">📞</div>
                    <h3>Telefone</h3>
                    <p>Fale diretamente com nosso suporte técnico.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="contact">
        <div class="container">

            <div class="services-header">
                <h2>Abrir Chamado</h2>
                <p>Descreva seu problema para que possamos ajudar.</p>
            </div>

            <form class="contact-form" method="POST" action="/chamados/store">
                @csrf

                <input type="text" name="nome" placeholder="Seu nome" required>

                <input type="email" name="email" placeholder="Seu email" required>

                <select name="tipo" required>
                    <option value="">Selecione o tipo de problema</option>

                    @if(class_exists(\App\Enums\Solicitacao::class))
                        @foreach(\App\Enums\Solicitacao::cases() as $s)
                            <option value="{{ $s->value }}">{{ $s->value }}</option>
                        @endforeach
                    @else
                        <!-- fallback -->
                        <option>Erro no sistema</option>
                        <option>Financeiro</option>
                        <option>Suporte técnico</option>
                    @endif
                </select>

                <textarea name="descricao" placeholder="Descreva o problema..." rows="5" required></textarea>

                <button type="submit" class="btn btn-primary">
                    Enviar Chamado
                </button>
            </form>

        </div>
    </section>

    <section class="faq">
        <div class="container">

            <div class="services-header">
                <h2>Perguntas Frequentes</h2>
            </div>

            <div class="faq-item">
                <h3>Como acessar minha conta?</h3>
                <p>Utilize o botão de login no topo do site.</p>
            </div>

            <div class="faq-item">
                <h3>Qual o tempo de resposta?</h3>
                <p>Nosso tempo médio é de até 24h úteis.</p>
            </div>

            <div class="faq-item">
                <h3>Como abrir um chamado?</h3>
                <p>Preencha o formulário acima com os detalhes do problema.</p>
            </div>

        </div>
    </section>

    <footer class="footer">
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand">
                    <img src="../assets/logo-kmf.png" alt="KMF Sistemas Logo">
                    <p>Soluções digitais de alta performance.</p>
                </div>

                <div class="footer-contact">
                    <h4>Contato</h4>
                    <div>📍 Maceió/AL</div>
                    <div>📞 (82) 99999-9999</div>
                    <div>✉ contato@suportja.com.br</div>
                </div>

            </div>

            <div class="footer-bottom">
                © 2026 SuporteJA
            </div>

        </div>
    </footer>

</body>
</html>