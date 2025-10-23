<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/just-validate@3.5.1/dist/css/justValidateTooltip.min.css">
    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>
    <title>Document</title>
</head>

<body>
    <div class="tela-preacesso">
        <div class="preacesso-itens">
            <div class="loader">
                <span><span></span><span></span><span></span><span></span></span>
                <div class="base">
                    <span></span>
                    <div class="face"></div>
                </div>
            </div>
            <div class="longfazers">
                <span></span><span></span><span></span><span></span>
            </div>
            <label class="preacesso-frase-impacto">Decole no <span class="galaxy-text">universo</span> do
                entretenimento</label>
            <div class="preacesso-botoes">
                <button class="preacesso-botao-cadastro-manual" id="preacesso-botao-cadastrar">Cadastrar</button>
                <button class="preacesso-botao-entrar-manual" id="preacesso-botao-entrar">Entrar</button>
            </div>
            <label class="preacesso-aviso-termos">Ao criar uma conta, você concorda com os nossos <b>Termos de
                    Serviço</b> e <b>Política de Privacidade.</b></label>
        </div>
        <form class="preacesso-form-itens" id="login-itens">
            <button class="preacesso-botao-voltar" id="login-botao-voltar"></button>
            <div class="preacesso-cabecalho">
                <label class="preacesso-titulo">Entrar</label>
                <label class="preacesso-subtitulo">Insira suas credenciais e se conecte de volta com o universo do
                    cinema.</label>
            </div>
            <div class="preacesso-campos">
                <div class="preacesso-campo">
                    <label for="login-email">E-mail</label>
                    <input class="preacesso-input-campo" type="email" name="login-email" id="login-email" required tabindex="1">
                </div>
                <div class="preacesso-campo">
                    <label for="login-senha">Senha</label>
                    <input class="preacesso-input-campo" type="password" name="login-senha" id="login-senha" required tabindex="2">
                </div>
                <div class="preacesso-rodape">
                    <div class="preacesso-checkbox-item">
                        <input class="preacesso-checkbox-campo" type="checkbox" name="login-lembrar" id="login-lembrar">
                        <label for="login-lembrar">Lembrar</label>
                    </div>
                    <div class="preacesso-esquecisenha">
                        <label class="preacesso-titulo-esquecisenha">Esqueceu sua senha?</label>
                    </div>
                </div>
            </div>
            <button class="preacesso-botao-submit" id="login-submit">Entrar</button>
            <div class="preacesso-erro" id="login-erro">Email ou senha inválidos</div>
        </form>


        <form class="preacesso-form-itens" id="cadastro-itens">
            <button class="preacesso-botao-voltar" id="cadastro-botao-voltar"></button>
            <div class="preacesso-cabecalho">
                <label class="preacesso-titulo">Criar conta</label>
                <label class="preacesso-subtitulo">Um passo de entrar no universo do entretenimento.</label>
            </div>
            <div class="preacesso-campos">
                <div class="preacesso-campo">
                    <label for="cadastro-nome">Nome</label>
                    <input class="preacesso-input-campo" type="nome" name="cadastro-nome" id="cadastro-nome" required tabindex="1">
                </div>
                <div class="preacesso-campo">
                    <label for="cadastro-email">E-mail</label>
                    <input class="preacesso-input-campo" type="email" name="cadastro-email" id="cadastro-email" required tabindex="2">
                </div>
                <div class="preacesso-campo">
                    <label for="cadastro-senha">Senha</label>
                    <input class="preacesso-input-campo" type="password" name="cadastro-senha" id="cadastro-senha" required tabindex="3">
                </div>
                <div class="preacesso-rodape">
                    <div class="preacesso-checkbox-item">
                        <input class="preacesso-checkbox-campo" type="checkbox" name="cadastro-acordo"
                            id="cadastro-acordo">
                        <label for="cadastro-acordo">Eu estou de acordo com os <b style="text-decoration: underline;">Termos de Serviço</b>.</label>
                    </div>
                </div>
            </div>
            <button class="preacesso-botao-submit" id="cadastro-submit">Criar conta</button>
            <div class="preacesso-erro" id="cadastro-erro">Preencha os campos!</div>
        </form>
    </div>
</body>
<script>
    // ==== ELEMENTOS & HELPERS ====
    const tela = document.querySelector('.tela-preacesso');
    const loginErro = document.getElementById('login-erro');
    const cadastroErro = document.getElementById('cadastro-erro');

    const mostrarErroGlobal = el => el.style.opacity = '1';
    const esconderErroGlobal = el => el.style.opacity = '0';

    function enviarDados(url, dados, onSucesso, onErro) {
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(dados).toString()
            })
            .then(r => r.json())
            .then(data => data.success ? onSucesso() : onErro())
            .catch(onErro);
    }

    // ==== INICIALIZAÇÃO DO JUSTVALIDATE ====
    let loginValidate, cadastroValidate;
    document.addEventListener('DOMContentLoaded', () => {
        // Opções comuns para as labels de erro individuais
        const commonOpts = {
            errorLabelCssClass: 'preacesso-erro-individual', // usa sua classe
            errorFieldCssClass: 'campo-erro', // classe opcional caso queira estilizar o input com erro
            focusInvalidField: true,
            lockForm: true
        };

        // LOGIN
        loginValidate = new JustValidate('#login-itens', commonOpts);
        loginValidate
            .addField('#login-email', [{
                    rule: 'required',
                    errorMessage: 'E-mail é obrigatório'
                },
                {
                    rule: 'email',
                    errorMessage: 'E-mail inválido'
                }
            ])
            .addField('#login-senha', [{
                    rule: 'required',
                    errorMessage: 'Senha é obrigatória'
                },
                {
                    rule: 'minLength',
                    value: 6,
                    errorMessage: 'Senha deve ter pelo menos 6 caracteres'
                }
            ])
            .onSuccess(() => {
                // coleta limpa
                const email = document.getElementById('login-email').value.trim();
                const senha = document.getElementById('login-senha').value.trim();

                enviarDados('components/login-manual.php', {
                        email,
                        senha
                    },
                    () => location.href = 'principal.php',
                    () => mostrarErroGlobal(loginErro)
                );
            });


        // CADASTRO
        cadastroValidate = new JustValidate('#cadastro-itens', commonOpts);
        cadastroValidate
            .addField('#cadastro-nome', [{
                    rule: 'required',
                    errorMessage: 'Nome é obrigatório'
                },
                {
                    rule: 'minLength',
                    value: 3,
                    errorMessage: 'Nome deve ter pelo menos 3 letras'
                }
            ])
            .addField('#cadastro-email', [{
                    rule: 'required',
                    errorMessage: 'E-mail é obrigatório'
                },
                {
                    rule: 'email',
                    errorMessage: 'E-mail inválido'
                }
            ])
            .addField('#cadastro-senha', [{
                    rule: 'required',
                    errorMessage: 'Senha é obrigatória'
                },
                {
                    rule: 'minLength',
                    value: 6,
                    errorMessage: 'Mínimo de 6 caracteres'
                }
            ])
            .addField('#cadastro-acordo', [{
                rule: 'required',
                errorMessage: 'Você deve aceitar os Termos de Serviço'
            }])
            .onSuccess(() => {
                const nome = document.getElementById('cadastro-nome').value.trim();
                const email = document.getElementById('cadastro-email').value.trim();
                const senha = document.getElementById('cadastro-senha').value.trim();

                enviarDados('components/cadastro-manual.php', {
                        nome,
                        email,
                        senha
                    },
                    () => location.href = 'principal.php',
                    () => mostrarErroGlobal(cadastroErro)
                );
            });
        cadastroValidate.onFail(() => {
            const checkbox = document.getElementById('cadastro-acordo');
            if (!checkbox.checked) {
                checkbox.classList.add('erro');
                setTimeout(() => checkbox.classList.remove('erro'), 400); // tempo da animação
            }
        });

        // esconder mensagens globais quando usuário digita nos inputs
        ['login-email', 'login-senha', 'cadastro-nome', 'cadastro-email', 'cadastro-senha'].forEach(id => {
            const ev = document.getElementById(id);
            if (ev) ev.addEventListener('input', () => {
                esconderErroGlobal(loginErro);
                esconderErroGlobal(cadastroErro);
            });
        });
        const acordo = document.getElementById('cadastro-acordo');
        if (acordo) acordo.addEventListener('change', () => esconderErroGlobal(cadastroErro));
    });

    // ==== UI: alternar telas (mantém seu efeito) ====
    function alternarTela(tipo) {
        tela.classList.toggle(`mostrar-${tipo}`);
        const ativo = tela.classList.contains(`mostrar-${tipo}`);
        tela.style.setProperty('--blur-before', ativo ? '5px' : '1px');
        tela.style.setProperty('--brightness-before', ativo ? '0.5' : '1');

        if (!ativo) {
            setTimeout(() => {
                document.querySelectorAll(`#${tipo}-itens input`).forEach(i => {
                    if (i.type === 'checkbox') i.checked = false;
                    else i.value = '';
                });
                // Limpa mensagens individuais do JustValidate (se tiver)
                // JustValidate cria labels internas; usar a API para limpar erros visuais:
                if (tipo === 'login' && loginValidate) loginValidate.refresh();
                if (tipo === 'cadastro' && cadastroValidate) cadastroValidate.refresh();
                esconderErroGlobal(loginErro);
                esconderErroGlobal(cadastroErro);
            }, 1000);
        }
    }

    document.getElementById('preacesso-botao-entrar').onclick = () => alternarTela('login');
    document.getElementById('preacesso-botao-cadastrar').onclick = () => alternarTela('cadastro');
    document.getElementById('login-botao-voltar').onclick = () => alternarTela('login');
    document.getElementById('cadastro-botao-voltar').onclick = () => alternarTela('cadastro');
</script>

</html>