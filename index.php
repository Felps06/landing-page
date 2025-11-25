<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="src/style/styles.css">
        <link rel="stylesheet" href="src/style/header.css">
        <link rel="stylesheet" href="src/style/home.css">
    >

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <title>Landing Page</title>
    </head>
    <body>
        <header>
            <nav id="navbar"> 
                <i class="fa-solid fa-tractor" id="nav_logo"> Backhoe Loader</i>

                <ul id="nav_list">
                    <li class="nav-item active">
                        <a href="#home">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Retroescavadeira</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Gado</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Caminhão</a>
                    </li>
                    <li class="nav-item">
                        <a href="#testimonials">Avaliações</a>
                    </li>
                </ul>

                

                <button class="btn-default" onclick="window.location.href='logar.php'">
        Login
    </button>
    <button class="btn-default" onclick="window.location.href='cadastro.php'">
        cadastrar
    </button>


                <button id="mobile_btn">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </nav>

            <div id="mobile_menu">
                <ul id="mobile_nav_list">
                    <li class="nav-item">
                        <a href="#home">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Retroescavadeira</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Gado</a>
                    </li>
                    <li class="nav-item">
                        <a href="#menu">Caminhão</a>
                    </li>
                    
                </ul>
                <button class="btn-default" onclick="window.location.href='logar.php    '">
        Login
    </button>
    <button class="btn-default" onclick="window.location.href='cadastro.php'">
        cadastrar
    </button>
        
            </div>
        </header>
        <div id="sol">
            <h1 class="title">
                        Melhor serviços em terraplanagem e fretes do 
                        <span>Vale do Ivai</span>
            </h1>
        </div>
        <div id="banner">
    <div class="banner-item">
        <img src="src/img/retro.jpg" alt="Retroescavadeira">
        <p>Retroescavadeira<br>Terraplanagem, escavações, nivelamentos</p>
        <a href="#menu" class="btn-banner">Ver mais</a>
    </div>

    <div class="banner-item">
        <img src="src/img/gado.jpeg" alt="Gado">
        <p>Gado<br>Transporte com segurança e cuidado com o seu animal (vaca, boi, bezerro)</p>
        <a href="#menu" class="btn-banner">Ver mais</a>
    </div>

    <div class="banner-item">
        <img src="src/img/vasculante.webp" alt="Caminhão Vasculante">
        <p>Caminhão -Basculante<br>Transporte de terra, pedra e materiais de construção</p>
        <a href="#menu" class="btn-banner">Ver mais</a>
    </div>

    <div class="banner-item">
        <img src="src/img/safra.jpg" alt="Safra">
        <p>Caminhão - Safra<br>Frete de grãos e produtos agrícolas</p>
        <a href="#menu" class="btn-banner">Ver mais</a>
    </div>
    </div>
        <main id="content">
            <section id="home">
                <div class="shape"></div>
                <div id="cta">
                    <p class="description">
                        Somos uma pequena empresa voltada a serviços rurais, terraplanagem, de carreador, fossa, represa.<br> E também fazemos fretes 
                        com um Caminhão vasculante para terras, pedras, e um Caminhão para frete de <br> safra e mudanças, e uma caminhonete para frete de gados e cavalos.
                    </p>

                    <div id="cta_buttons">
                        <a href="#" class="btn-default">Ver serviços</a>

                        <a href="tel:+43996092923" id="phone_button">
                            <button class="btn-default">
                                <i class="fa-solid fa-phone"></i>
                                
                            </button>
                            (43) 9 9609-2923
                        </a>
                    </div>

                    <div class="social-media-buttons">
                        <a href="c:\Users\CJ Informatica\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\TempState\87019FB492FE6F03C3BDB29CF2FFB6EB\Imagem do WhatsApp de 2025-10-17 à(s) 13.37.45_2e5f5aa1.jpg">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </section>
            <section id="menu">
        <h2 class="section-title">Serviços com Retroescavadeira</h2>
        <h3 class="section-subtitle">
            Realizamos atividades de escavação, movimentação de terra e materiais, nivelamento de terrenos e abertura de valas para obras civis e agrícolas.
            Garantimos eficiência, segurança e qualidade em cada serviço.
        </h3>

        <div id="serviços">
            <div class="serviço">
                <img src="src/img/retro.jpg" class="serviço-heart" alt="Retroescavadeira">
                
                <h3 class="serviço-terra">
                    Principais Serviços
                </h3>

                <ul class="serviço-description">
                    <li>Escavações e nivelamentos de terrenos</li>
                    <li>Abertura de valas e fossas</li>
                    <li>Limpeza de terrenos e movimentação de terra e entulhos</li>
                    <li>Preparação de solo para construções</li>
                    <li>Abertura de represas, carreadores e drenagens</li>
                </ul>

                <div class="serviço-price">
                    <h4>R$270,00 por hora</h4>
                    <a href="tel:+43996092923" class="btn-default">
                        <i class="fa-solid fa-phone"></i> Entre em contato
                    </a>
                </div>
            </div>
        </div>  
    </section>
    <section id="menu-gado">
        <h2 class="section-title">Serviços de Transporte de Gado</h2>
        <h3 class="section-subtitle">
            Transporte seguro e cuidadoso de animais, garantindo integridade e conforto durante o trajeto.
        </h3>

        <div id="serviços">
            <div class="serviço">
                <img src="src/img/gado.jpeg" class="serviço-heart" alt="Transporte de Gado">
                
                <h3 class="serviço-terra">Principais Serviços</h3>
                <ul class="serviço-description">
                    <li>Transporte de vacas, bois e bezerros</li>
                    <li>Embarque e desembarque com segurança</li>
                    <li>Transporte para fazendas, feiras ou leilões</li>
                    <li>Atendimento personalizado para cada tipo de animal</li>
                </ul>

                <div class="serviço-price">
                    <h4>R$210,00 por viagem</h4>
                    <a href="tel:+43996092923" class="btn-default">
                        <i class="fa-solid fa-phone"></i> Entre em contato
                    </a>
                </div>
            </div>
        </div>  
    </section>
    <section id="menu-safra">
        <h2 class="section-title">Serviços com Caminhão para Safra</h2>
        <h3 class="section-subtitle">
            Transporte de grãos e produtos agrícolas com segurança, mantendo a qualidade da carga durante o trajeto.
        </h3>

        <div id="serviços">
            <div class="serviço">
                <img src="src/img/safra.jpg" class="serviço-heart" alt="Caminhão para Safra">
                <img src="src/img/vasculante.webp" class="serviço-heart">
                
                <h3 class="serviço-terra">Principais Serviços</h3>
                <ul class="serviço-description">
                    <li>Transporte de grãos como milho, soja e trigo</li>
                    <li>Entrega em armazéns, silos e cooperativas</li>
                    <li>Serviço rápido e seguro para pequenas e grandes quantidades</li>
                    <li>Manuseio cuidadoso da carga para evitar perdas</li>
                </ul>

                <div class="serviço-price">
                    <h4>R$270,00 por viagem</h4>
                    <a href="tel:+43996092923" class="btn-default">
                        <i class="fa-solid fa-phone"></i> Entre em contato
                    </a>
                </div>
            </div>
        </div>  
    </section>
        </main>
        <script src="src/javascript/script.js"></script>
    </body>
    </html>