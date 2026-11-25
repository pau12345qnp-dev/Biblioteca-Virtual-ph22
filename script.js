
// Aguarda o carregamento completo da página
document.addEventListener('DOMContentLoaded', function() {

    console.log("Biblioteca Virtual carregada com sucesso!");

    // Verifica se estamos na página inicial
    const ehPaginaInicial =
        window.location.pathname.includes('index.html') ||
        window.location.pathname.endsWith('/') ||
        window.location.pathname === '';

    if (ehPaginaInicial) {

        // 1. Criação dos estilos do widget
        const estiloAnimacao = document.createElement('style');

        estiloAnimacao.innerHTML = `

            @keyframes flutuar {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes virarPagina {
                0% {
                    transform: rotateY(0deg);
                }
                50% {
                    transform: rotateY(-180deg);
                }
                100% {
                    transform: rotateY(0deg);
                }
            }

            @keyframes aparecer {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .widget-leitura {
                position: fixed;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                width: 440px;
                max-width: calc(100% - 30px);
                background: linear-gradient(135deg, #1e3a8a, #2563eb);
                color: white;
                padding: 25px;
                border-radius: 18px;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.4);
                z-index: 99999;
                animation: flutuar 4s ease-in-out infinite,
                           aparecer 0.8s ease;
                border: 2px solid rgba(255,255,255,0.3);
                transition: box-shadow 0.3s, background 0.3s;
            }

            .widget-leitura:hover {
                box-shadow: 0 15px 40px rgba(0,0,0,0.55);
            }

            .icone-livro {
                font-size: 55px;
                display: inline-block;
                animation: virarPagina 4s ease-in-out infinite;
                transform-style: preserve-3d;
            }

            .texto-widget h4 {
                margin: 0 0 8px;
                font-size: 25px;
                font-weight: bold;
            }

            .texto-widget p {
                margin: 0;
                font-size: 15px;
                line-height: 1.5;
            }

            .botoes-widget {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 8px;
            }

            .botoes-widget button,
            .botoes-widget a {
                padding: 12px 18px;
                border: none;
                border-radius: 8px;
                background-color: white;
                color: #1e3a8a;
                font-size: 14px;
                font-weight: bold;
                text-decoration: none;
                cursor: pointer;
                transition: 0.3s;
            }

            .botoes-widget button:hover,
            .botoes-widget a:hover {
                background-color: #dbeafe;
                transform: scale(1.05);
            }

            .botao-fechar-widget {
                position: absolute;
                top: 10px;
                right: 13px;
                background: transparent;
                border: none;
                color: white;
                font-size: 25px;
                cursor: pointer;
                transition: 0.3s;
            }

            .botao-fechar-widget:hover {
                color: #ffcccc;
                transform: scale(1.2);
            }

            .dica-leitura {
                display: none;
                background: rgba(255,255,255,0.15);
                padding: 12px;
                border-radius: 8px;
                width: 100%;
                font-size: 14px;
                line-height: 1.5;
                animation: aparecer 0.4s ease;
            }

            .dica-leitura.visivel {
                display: block;
            }

            @media (max-width: 500px) {
                .widget-leitura {
                    bottom: 15px;
                    padding: 20px 15px;
                }

                .texto-widget h4 {
                    font-size: 21px;
                }

                .icone-livro {
                    font-size: 42px;
                }

                .botoes-widget button,
                .botoes-widget a {
                    padding: 10px 12px;
                    font-size: 12px;
                }
            }

        `;

        document.head.appendChild(estiloAnimacao);


        // 2. Criação do widget de leitura
        const widgetLeitura = document.createElement('div');

        widgetLeitura.className = 'widget-leitura';

        widgetLeitura.innerHTML = `

            <button
                class="botao-fechar-widget"
                title="Fechar widget"
                aria-label="Fechar widget">
                &times;
            </button>

            <div class="icone-livro">📖</div>

            <div class="texto-widget">

                <h4>Hora da Leitura!</h4>

                <p>
                    A leitura abre portas para novos mundos.
                    Que tal descobrir uma nova história hoje?
                </p>

            </div>

            <div class="botoes-widget">

                <a href="livros.html">
                    📚 Explorar Acervo
                </a>

                <button class="botao-dica">
                    💡 Dica de Leitura
                </button>

            </div>

            <div class="dica-leitura"></div>

        `;

        document.body.appendChild(widgetLeitura);


        // 3. Botão para fechar o widget
        const botaoFechar =
            widgetLeitura.querySelector('.botao-fechar-widget');

        botaoFechar.addEventListener('click', function() {

            widgetLeitura.remove();

        });


        // 4. Dicas de leitura diferentes
        const dicas = [

            "Leia pelo menos 15 minutos por dia. Pequenos hábitos geram grandes resultados!",

            "Escolha livros sobre assuntos que despertam sua curiosidade.",

            "Procure um ambiente tranquilo para aproveitar melhor sua leitura.",

            "Anote as ideias mais interessantes encontradas durante a leitura.",

            "Experimente diferentes gêneros literários e descubra novos autores.",

            "Leia no seu próprio ritmo. O importante é aproveitar cada página!"

        ];


        // 5. Botão para mostrar dicas
        const botaoDica =
            widgetLeitura.querySelector('.botao-dica');

        const areaDica =
            widgetLeitura.querySelector('.dica-leitura');

        let ultimaDica = -1;

        botaoDica.addEventListener('click', function() {

            let novaDica;

            do {
                novaDica = Math.floor(Math.random() * dicas.length);
            } while (novaDica === ultimaDica);

            ultimaDica = novaDica;

            areaDica.textContent = dicas[novaDica];

            areaDica.classList.add('visivel');

            botaoDica.textContent = "💡 Outra Dica";

        });


        // 6. Fechar o widget usando a tecla ESC
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {

                widgetLeitura.remove();

            }

        });

    }

});
