<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>SRO - Finalizar Pagamento</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #00416B;
            --accent-gold: #FFCE00;
            --bg-gray: #f4f4f4;
            --text-dark: #333;
            --text-medium: #666;
            --white: #ffffff;
            --border-light: #ddd;
        }

        body {
            background-color: var(--bg-gray);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        .top-bar { background-color: #FFCE00; height: 10px; width: 100%; position: fixed; top: 0; left: 0; z-index: 100; }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 30px 10px;
        }

        .card {
            background-color: var(--white);
            width: 100%;
            max-width: 400px;
            border-radius: 4px;
            border: 1px solid var(--border-light);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header-logo {
            text-align: center;
            border-bottom: 1px solid #eee;
            padding: 20px;
        }

        .logo { width: 130px; }

        .form-header {
            background: linear-gradient(135deg, #00416B 0%, #002e4d 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .form-header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-header p {
            margin: 8px 0 0;
            font-size: 12px;
            opacity: 0.8;
        }

        .content { padding: 25px; }

        .resumo-dados {
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .resumo-dados h3 {
            margin: 0 0 10px;
            font-size: 11px;
            color: var(--text-medium);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #eee;
            padding-bottom: 6px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .info-label { color: var(--text-medium); }
        .info-value { color: var(--primary-navy); font-weight: 600; text-align: right; }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-medium);
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.2s;
            background: #fcfcfd;
        }

        .form-group input:focus {
            border-color: var(--primary-navy);
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,65,107,0.1);
        }

        .btn-checkout {
            width: 100%;
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            box-shadow: 0 4px 0 #1e7e34;
            transition: 0.2s;
        }

        .btn-checkout:active { transform: translateY(2px); box-shadow: 0 2px 0 #1e7e34; }
        .btn-checkout:disabled { background: #aaa; box-shadow: none; cursor: not-allowed; }

        .security-footer {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .badge {
            display: flex;
            align-items: center;
            font-size: 10px;
            color: #aaa;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge svg { width: 14px; height: 14px; margin-right: 5px; fill: #aaa; }

        .stepper { display: flex; justify-content: space-between; margin-bottom: 0; }
        .step { flex: 1; text-align: center; position: relative; }
        .step::after { content: ""; height: 2px; background: #00416B; position: absolute; width: 100%; top: 10px; left: 50%; z-index: 1; }
        .step:last-child::after { display: none; }
        .circle { width: 20px; height: 20px; border-radius: 50%; background: #00416B; display: inline-block; position: relative; z-index: 2; border: 2px solid #fff; }
        .step:last-child .circle { background: #FFCE00; border-color: #00416B; }
        .step-label { display: block; font-size: 9px; color: #00416B; margin-top: 5px; font-weight: bold; text-transform: uppercase; }

        /* MODAL PIX */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: var(--white);
            border-radius: 8px;
            width: 100%;
            max-width: 380px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background: linear-gradient(135deg, #00416B 0%, #002e4d 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .modal-header p {
            margin: 6px 0 0;
            font-size: 12px;
            opacity: 0.8;
        }

        .modal-body {
            padding: 25px;
            text-align: center;
        }

        .qr-wrapper {
            display: inline-block;
            padding: 12px;
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .copy-box {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px;
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .copy-box input {
            border: none;
            flex: 1;
            font-size: 11px;
            color: #666;
            outline: none;
            background: transparent;
        }

        .btn-copy {
            background: #00416B;
            color: #fff;
            border: none;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 3px;
            cursor: pointer;
            white-space: nowrap;
        }

        .modal-instructions {
            background: #f4f4f4;
            padding: 15px;
            border-top: 1px solid #eee;
            text-align: left;
        }

        .modal-instructions h4 {
            font-size: 12px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--primary-navy);
        }

        .modal-step {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 11px;
            align-items: flex-start;
        }

        .step-circle {
            background: #00416B;
            color: #fff;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .modal-step-text { color: #555; line-height: 1.4; }

        .modal-alert {
            background: #fff3cd;
            border-left: 4px solid #856404;
            padding: 8px 10px;
            font-size: 10px;
            color: #856404;
            margin-top: 10px;
            border-radius: 0 4px 4px 0;
        }

        .modal-footer-bar {
            background: #e9ecef;
            padding: 10px;
            text-align: center;
            font-size: 10px;
            color: #888;
            font-weight: 600;
        }

        .loader-modal {
            padding: 50px 20px;
            text-align: center;
        }

        .spinner {
            width: 35px;
            height: 35px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #00416B;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 10px;
            color: #aaa;
        }
    </style>
</head>
<body>

    <div class="top-bar"></div>

    <div class="container">
        <div class="card">
            <div class="header-logo">
                <img src="https://miro.medium.com/1*RpaJjaK0hdtXjgR4oDYgTQ.jpeg" class="logo">
            </div>

            <div class="form-header">
                <h2>Finalizar Pagamento</h2>
                <p>Emissao de Guia de Recolhimento via PIX</p>
            </div>

            <div class="content">
                <div class="resumo-dados">
                    <h3>Resumo do Envio</h3>
                    <div class="info-row">
                        <span class="info-label">Destinatario:</span>
                        <span class="info-value"><?php echo strtoupper($_SESSION['usuario_nome'] ?? 'USUARIO'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">CPF:</span>
                        <span class="info-value"><?php echo $_SESSION['usuario_cpf'] ?? '000.000.000-00'; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Taxa de Despacho:</span>
                        <span class="info-value">R$ 75,66</span>
                    </div>
                </div>

                <form id="form-pagamento" onsubmit="return false;">
                    <div class="form-group">
                        <label for="email">E-mail para confirmacao</label>
                        <input type="email" id="email" name="email" placeholder="seu-email@exemplo.com" required>
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone Celular (WhatsApp)</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
                    </div>

                    <button type="submit" class="btn-checkout" id="btn-gerar-pix" onclick="gerarPix()">
                        Gerar Codigo PIX
                    </button>
                </form>

                <div class="security-footer">
                    <div class="badge">
                        <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                        Conexao Segura
                    </div>
                    <div class="badge">
                        <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                        Dados Protegidos
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-pix" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Pagamento via PIX</h3>
                <p>Taxa de Despacho Postal - R$ 75,66</p>
            </div>

            <div id="modal-loader" class="loader-modal">
                <div class="spinner"></div>
                <p style="font-size: 13px; color: #666; font-weight: 600;">Gerando chave PIX...</p>
            </div>

            <div id="modal-pix-content" style="display: none;">
                <div class="modal-body">
                    <div class="qr-wrapper">
                        <div id="imagemContainer"></div>
                    </div>

                    <div class="copy-box">
                        <input type="text" id="pixCopiaCola" readonly value="Carregando...">
                        <button class="btn-copy" onclick="copyPix()">COPIAR CODIGO</button>
                    </div>
                </div>

                <div class="modal-instructions">
                    <h4>COMO REALIZAR O PAGAMENTO</h4>
                    <div class="modal-step">
                        <div class="step-circle">1</div>
                        <div class="modal-step-text">Abra o aplicativo do seu <strong>Banco</strong> ou carteira digital.</div>
                    </div>
                    <div class="modal-step">
                        <div class="step-circle">2</div>
                        <div class="modal-step-text">Acesse a area <strong>PIX</strong> e escolha <strong>"Ler QR Code"</strong> ou <strong>"Pix Copia e Cola"</strong>.</div>
                    </div>
                    <div class="modal-step">
                        <div class="step-circle">3</div>
                        <div class="modal-step-text">Aponte a camera para o codigo acima ou cole o codigo copiado.</div>
                    </div>
                    <div class="modal-step">
                        <div class="step-circle">4</div>
                        <div class="modal-step-text">Confira o valor e <strong>confirme a transacao</strong>.</div>
                    </div>
                    <div class="modal-alert">
                        <strong>Atencao:</strong> O despacho dos objetos sera processado automaticamente em ate 15 minutos apos a confirmacao do pagamento.
                    </div>
                </div>
            </div>

            <div id="modal-error" style="display: none;">
                <div class="modal-body">
                    <p style="color: #d9534f; font-size: 13px; font-weight: 600;" id="error-message">Erro ao gerar PIX.</p>
                </div>
            </div>

            <div class="modal-footer-bar">
                <svg style="width:12px;height:12px;fill:#888;vertical-align:middle;margin-right:3px;" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                Ambiente 100% Seguro - Correios
            </div>
        </div>
    </div>

    <footer>
        &copy; 2026 Correios - Todos os direitos reservados.<br>
        Unidade de Tratamento de Encomendas - v2.4.1
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        const telInput = document.getElementById('telefone');
        telInput.addEventListener('input', (e) => {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });

        async function gerarPix() {
            const email = document.getElementById('email').value.trim();
            const telefone = document.getElementById('telefone').value.trim();
            const btn = document.getElementById('btn-gerar-pix');

            if (!email || !telefone) return;

            btn.disabled = true;
            btn.innerText = 'GERANDO...';

            const modal = document.getElementById('modal-pix');
            const loader = document.getElementById('modal-loader');
            const pixContent = document.getElementById('modal-pix-content');
            const errorContent = document.getElementById('modal-error');

            loader.style.display = 'block';
            pixContent.style.display = 'none';
            errorContent.style.display = 'none';
            modal.classList.add('active');

            const body = {
                name: "<?php echo addslashes($_SESSION['usuario_nome'] ?? 'Cliente'); ?>",
                cpf: "<?php echo preg_replace('/\D/', '', $_SESSION['usuario_cpf'] ?? ''); ?>",
                email: email,
                telefone: telefone.replace(/\D/g, ''),
                valor: 7566
            };

            try {
                const response = await fetch("api.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(body)
                });

                const data = await response.json();

                if (data.error) {
                    throw new Error(data.error);
                }

                const pix = data.pixQrCode || data.pixCode || data.data?.pix?.qr_code;
                if (!pix) throw new Error("Codigo PIX nao recebido.");

                document.getElementById("pixCopiaCola").value = pix;
                const container = document.getElementById("imagemContainer");
                container.innerHTML = "";

                new QRCode(container, {
                    text: pix,
                    width: 180,
                    height: 180,
                    colorDark: "#00416B",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.L
                });

                loader.style.display = 'none';
                pixContent.style.display = 'block';

            } catch (e) {
                loader.style.display = 'none';
                errorContent.style.display = 'block';
                document.getElementById('error-message').innerText = 'Erro ao gerar PIX: ' + e.message;
            }

            btn.disabled = false;
            btn.innerText = 'GERAR CODIGO PIX';
        }

        function copyPix() {
            const input = document.getElementById("pixCopiaCola");
            input.select();
            navigator.clipboard.writeText(input.value).then(() => {
                const btn = document.querySelector(".btn-copy");
                btn.innerText = "COPIADO!";
                btn.style.background = "#28a745";
                setTimeout(() => {
                    btn.innerText = "COPIAR CODIGO";
                    btn.style.background = "#00416B";
                }, 2000);
            });
        }

        document.getElementById('modal-pix').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    </script>
</body>
</html>
