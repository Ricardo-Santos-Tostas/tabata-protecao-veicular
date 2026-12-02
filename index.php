<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Tábata Andrade — Consultora Universo AGV. Proteção veicular com atendimento pessoal. Cotação rápida pelo WhatsApp.">
  <title><?= htmlspecialchars(SITE_NAME) ?> · <?= htmlspecialchars(SITE_ROLE) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <a class="skip-link" href="#conteudo">Ir ao conteúdo</a>

  <header class="site-header" data-header>
    <div class="shell header-inner">
      <a class="brand" href="#topo">
        <span class="brand-name">Tábata Andrade</span>
        <span class="brand-role">Consultora · Universo AGV</span>
      </a>
      <nav class="nav" aria-label="Principal">
        <a href="#protecao">Proteção</a>
        <a href="#coberturas">Coberturas</a>
        <a href="#tabata">Atendimento</a>
        <a href="#cotacao">Cotação</a>
        <a href="#faq">FAQ</a>
      </nav>
      <button class="btn btn-wa btn-sm header-cta" type="button" data-wa-open>WhatsApp</button>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-mobile" data-nav-toggle>
        <span class="sr-only">Menu</span>
        <span></span><span></span>
      </button>
    </div>
    <div class="menu-mobile" id="menu-mobile" data-menu hidden>
      <a href="#protecao">Proteção</a>
      <a href="#coberturas">Coberturas</a>
      <a href="#tabata">Atendimento</a>
      <a href="#cotacao">Cotação</a>
      <a href="#faq">FAQ</a>
      <button class="btn btn-wa" type="button" data-wa-open>Falar no WhatsApp</button>
    </div>
  </header>

  <main id="conteudo">
    <section class="hero" id="topo">
      <div class="hero-media" aria-hidden="true">
        <img src="assets/img/hero-slider.jpg" alt="" width="1600" height="900" fetchpriority="high">
        <div class="hero-veil"></div>
      </div>
      <div class="shell hero-content">
        <p class="hero-kicker reveal" data-reveal>Consultora Universo AGV</p>
        <h1 class="hero-brand reveal" data-reveal>Tábata Andrade</h1>
        <p class="hero-lead reveal" data-reveal>
          Seu veículo protegido, com quem responde de verdade — cotação clara e atendimento pessoal pelo WhatsApp.
        </p>
        <div class="hero-ctas reveal" data-reveal>
          <button class="btn btn-wa btn-lg" type="button" data-wa-open>
            Pedir cotação no WhatsApp
          </button>
          <a class="btn btn-ghost btn-lg" href="#cotacao">Como funciona</a>
        </div>
        <p class="hero-proof reveal" data-reveal>
          Associação de proteção veicular · +1 milhão de veículos · 10+ anos
        </p>
      </div>
    </section>

    <section class="section section-protecao" id="protecao">
      <div class="shell split">
        <div class="split-copy reveal" data-reveal>
          <h2>O que é proteção veicular</h2>
          <p>
            É um modelo de proteção oferecido por associações, com adesão acessível e regras claras.
            Em vez de burocracia de seguro tradicional, você entra como associado e conta com coberturas
            e assistência conforme o plano escolhido.
          </p>
          <p>
            Ideal para quem quer proteger o carro ou a moto sem perder o sono com imprevistos —
            e quer alguém do outro lado para orientar na hora certa.
          </p>
        </div>
        <figure class="split-visual reveal" data-reveal>
          <img src="assets/img/servico-carro.png" alt="Carro protegido — ilustração Universo AGV" width="640" height="400" loading="lazy">
        </figure>
      </div>
    </section>

    <section class="section section-coberturas" id="coberturas">
      <div class="shell">
        <header class="section-head reveal" data-reveal>
          <h2>Coberturas e benefícios</h2>
          <p>Principais proteções que entram no dia a dia — detalhe final depende do plano.</p>
        </header>
        <ul class="coverage-list">
          <li class="reveal" data-reveal><strong>Roubo e furto</strong><span>Proteção contra perda do veículo</span></li>
          <li class="reveal" data-reveal><strong>Colisão</strong><span>Suporte quando o imprevisto acontece</span></li>
          <li class="reveal" data-reveal><strong>Fenômenos da natureza</strong><span>Chuva, granizo e eventos climáticos</span></li>
          <li class="reveal" data-reveal><strong>Assistência 24h</strong><span>Reboque, chaveiro, bateria, pneu</span></li>
          <li class="reveal" data-reveal><strong>Terceiros</strong><span>Danos materiais conforme o plano</span></li>
          <li class="reveal" data-reveal><strong>Extras do plano</strong><span>Transporte, hospedagem e mais</span></li>
        </ul>
        <p class="fine-print reveal" data-reveal>
          Coberturas e condições seguem o regulamento da associação e o plano contratado.
        </p>
      </div>
    </section>

    <section class="section section-tabata" id="tabata">
      <div class="shell tabata-grid">
        <div class="tabata-copy reveal" data-reveal>
          <h2>Por que falar com a Tábata</h2>
          <p>
            Você não fala com um formulário genérico. Fala com a consultora que acompanha
            a cotação, tira dúvidas e te orienta no melhor caminho para o seu veículo.
          </p>
          <ul class="check-list">
            <li>Atendimento pessoal e direto no WhatsApp</li>
            <li>Explicação simples de planos e coberturas</li>
            <li>Acompanhamento na adesão e na ativação</li>
            <li>Parceria com a Universo AGV — associação reconhecida</li>
          </ul>
          <button class="btn btn-wa" type="button" data-wa-open>Chamar a Tábata</button>
        </div>
        <aside class="tabata-panel reveal" data-reveal>
          <img class="agv-mark" src="assets/img/logo-agv.webp" alt="Universo AGV" width="160" height="48" loading="lazy">
          <blockquote>
            “Proteja suas conquistas. Seu veículo é resultado de trabalho — merece tranquilidade de verdade.”
          </blockquote>
          <p class="panel-meta">Tábata Andrade<br>Consultora Universo AGV</p>
          <a class="ig-link" href="<?= htmlspecialchars(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">Instagram @ftabata094</a>
        </aside>
      </div>
    </section>

    <section class="section section-steps" id="cotacao">
      <div class="shell">
        <header class="section-head reveal" data-reveal>
          <h2>Como funciona a cotação</h2>
          <p>Três passos. Sem burocracia. Resposta pelo WhatsApp.</p>
        </header>
        <ol class="steps">
          <li class="reveal" data-reveal>
            <span class="step-num">01</span>
            <h3>Me chama</h3>
            <p>Informe seu nome, o modelo do veículo e a placa — eu te respondo no WhatsApp.</p>
          </li>
          <li class="reveal" data-reveal>
            <span class="step-num">02</span>
            <h3>Recebe a proposta</h3>
            <p>Eu monto as opções de proteção alinhadas ao seu perfil e orçamento.</p>
          </li>
          <li class="reveal" data-reveal>
            <span class="step-num">03</span>
            <h3>Escolhe e ativa</h3>
            <p>Você escolhe o plano, faz a adesão e, após ativação, a cobertura começa — sem carência.</p>
          </li>
        </ol>
        <div class="steps-cta reveal" data-reveal>
          <button class="btn btn-wa btn-lg" type="button" data-wa-open>
            Quero minha cotação
          </button>
        </div>
      </div>
    </section>

    <section class="section section-faq" id="faq">
      <div class="shell narrow">
        <header class="section-head reveal" data-reveal>
          <h2>Perguntas frequentes</h2>
          <p>Respostas rápidas — detalhes oficiais na Universo AGV.</p>
        </header>
        <div class="faq" data-faq>
          <details class="faq-item reveal" data-reveal open>
            <summary>Vocês são associação, seguradora ou cooperativa?</summary>
            <p>
              A Universo AGV é uma associação de proteção veicular. Não é seguradora tradicional:
              o modelo é associativo, com adesão e regulamento próprios.
            </p>
          </details>
          <details class="faq-item reveal" data-reveal>
            <summary>Existe carência?</summary>
            <p>
              Não há carência: assim que a proteção estiver ativa no sistema, as coberturas
              e benefícios do plano escolhido já podem ser utilizados.
            </p>
          </details>
          <details class="faq-item reveal" data-reveal>
            <summary>A cobertura é 100% da Tabela FIPE?</summary>
            <p>
              Em geral, sim, em casos de roubo, furto ou perda total. Há exceções (por exemplo
              veículos de leilão, chassi recuperado/remarcado, adaptações PCD e táxis),
              com depreciação prevista no regulamento.
            </p>
          </details>
          <details class="faq-item reveal" data-reveal>
            <summary>Como é a vistoria?</summary>
            <p>
              Pode ser online ou presencial, com orientação da consultora durante o processo de adesão.
            </p>
          </details>
          <details class="faq-item reveal" data-reveal>
            <summary>A Universo AGV está na SUSEP?</summary>
            <p>
              Sim: a associação está cadastrada na SUSEP e em processo de regularização conforme
              a legislação vigente (LC 213/2025). Para o status atualizado, consulte o site oficial.
            </p>
          </details>
        </div>
        <p class="fine-print reveal" data-reveal>
          Informações adaptadas do conteúdo institucional da
          <a href="<?= htmlspecialchars(AGV_URL) ?>" target="_blank" rel="noopener noreferrer">Universo AGV</a>.
          Condições finais constam no regulamento e no plano contratado.
        </p>
      </div>
    </section>

    <section class="section section-contato" id="contato">
      <div class="shell contato-box reveal" data-reveal>
        <h2>Pronto para proteger seu veículo?</h2>
        <p>Fale comigo agora. Cotação rápida, linguagem simples e acompanhamento de perto.</p>
        <div class="contato-actions">
          <button class="btn btn-wa btn-lg" type="button" data-wa-open>
            WhatsApp · (71) 99615-3773
          </button>
          <a class="btn btn-ghost" href="<?= htmlspecialchars(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">
            Instagram
          </a>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="shell footer-inner">
      <div>
        <strong>Tábata Andrade</strong>
        <span>Consultora Universo AGV</span>
      </div>
      <div class="footer-links">
        <button class="linkish" type="button" data-wa-open>WhatsApp</button>
        <a href="<?= htmlspecialchars(INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
        <a href="<?= htmlspecialchars(AGV_URL) ?>" target="_blank" rel="noopener noreferrer">universoagv.com.br</a>
      </div>
      <p class="footer-note">
        Página pessoal de consultoria. Proteção veicular oferecida pela associação Universo AGV,
        sujeita a regulamento e disponibilidade de plano.
      </p>
    </div>
  </footer>

  <button class="fab-wa" type="button" data-fab data-wa-open aria-label="Pedir cotação no WhatsApp">
    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path fill="currentColor" d="M12.04 2C6.58 2 2.15 6.4 2.15 11.84c0 1.96.52 3.8 1.44 5.4L2 22l4.92-1.55a9.86 9.86 0 0 0 5.12 1.4h.01c5.46 0 9.89-4.4 9.89-9.84C21.94 6.4 17.5 2 12.04 2zm5.76 14.05c-.24.68-1.4 1.24-1.94 1.32-.5.07-1.13.1-1.82-.11-.42-.13-.96-.31-1.66-.61-2.92-1.26-4.82-4.2-4.96-4.39-.14-.2-1.16-1.54-1.16-2.94 0-1.4.73-2.08 1-2.36.24-.26.54-.33.72-.33h.52c.16 0 .38-.06.6.46.24.54.8 1.86.87 2 .07.13.12.29.02.46-.1.18-.15.29-.3.45-.14.15-.3.34-.43.46-.14.13-.29.27-.12.53.16.26.73 1.2 1.56 1.95 1.08.96 1.98 1.26 2.26 1.4.28.14.44.12.6-.07.17-.2.7-.81.88-1.09.19-.28.37-.23.62-.14.26.1 1.64.77 1.92.91.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg>
  </button>

  <div class="wa-modal" id="wa-modal" data-wa-modal hidden>
    <div class="wa-modal-backdrop" data-wa-close tabindex="-1"></div>
    <div class="wa-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="wa-modal-title">
      <button class="wa-modal-x" type="button" data-wa-close aria-label="Fechar">&times;</button>
      <h2 id="wa-modal-title">Cotação no WhatsApp</h2>
      <p class="wa-modal-lead">Informe seu nome, o modelo e a placa. Eu abro o WhatsApp com a mensagem pronta.</p>
      <form class="wa-form" data-wa-form novalidate>
        <label>
          <span>Seu nome</span>
          <input type="text" name="nome" autocomplete="name" required maxlength="80" placeholder="Ex.: Ana Souza">
        </label>
        <label>
          <span>Modelo do veículo</span>
          <input type="text" name="modelo" autocomplete="off" required maxlength="100" placeholder="Ex.: Gol 1.0 2019">
        </label>
        <label>
          <span>Placa</span>
          <input type="text" name="placa" autocomplete="off" required maxlength="10" placeholder="Ex.: OUL1A23" inputmode="text" spellcheck="false">
        </label>
        <button class="btn btn-wa btn-lg" type="submit">Continuar no WhatsApp</button>
      </form>
    </div>
  </div>

  <script>
    window.TABATA_WA = {
      number: <?= json_encode(WHATSAPP_NUMBER, JSON_UNESCAPED_UNICODE) ?>
    };
  </script>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
