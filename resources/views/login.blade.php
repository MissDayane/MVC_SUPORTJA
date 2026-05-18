<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte Já - Login</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .hero {
        background: linear-gradient(120deg, #2563eb, #1e3a8a);
        color: #1f1f1f;
        padding: 80px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        padding: 40px 30px;
        border-radius: var(--radius);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin: auto;
        border-radius: 12px;
    }

    .input-group-text {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .form-control {
        border: 1px solid #e2e8f0;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: none;
    }

    #btnLogin {
        width: 100%;
        margin-top: 10px;
    }

    .feedback {
        font-size: 0.85rem;
        margin-top: 5px;
        color: #ef4444;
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
        
    </header>

    <section class="hero">
        <div class="container">
            <div class="login-card">
                <h2>Login</h2>

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Entrar</button>
                </form>

            </div>
        </div>
    </section>   

    <footer class="footer">
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand">
                    <img src="../assets/logo-kmf.png" alt="SuporteJA Logo">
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