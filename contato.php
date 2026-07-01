<?php

require __DIR__ . '/lib/site.php';
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head('Contato | joaomarcos.design', 'Contato para novos projetos e colaboracoes.'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('contato'); ?>

      <main id="conteudo">
        <section class="page-hero section-grid" aria-labelledby="contact-title">
          <div>
            <p class="eyebrow">contato</p>
            <h1 id="contact-title">vamos criar algo incr&iacute;vel juntos?</h1>
          </div>
          <p>
            Aberto a novos projetos, colabora&ccedil;&otilde;es e conversas sobre produto,
            UX, UI e design systems.
          </p>
        </section>

        <section class="contact-page section-grid" aria-label="Opcoes de contato">
          <div class="contact-page-copy">
            <p class="section-kicker">fale comigo</p>
            <h2>escolha o melhor canal para come&ccedil;armos a conversa.</h2>
            <p>Respondo por e-mail, LinkedIn ou WhatsApp.</p>
            <a class="button button-primary" href="mailto:joaomarcosdesign@outlook.com">
              <span>enviar e-mail</span>
              <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            </a>
          </div>

          <div class="contact-options">
            <a class="contact-option" href="mailto:joaomarcosdesign@outlook.com">
              <span><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
              <div>
                <h2>E-mail</h2>
                <p>joaomarcosdesign@outlook.com</p>
              </div>
            </a>
            <a class="contact-option" href="https://www.linkedin.com/in/joao-marcos-quintiliano-dos-santos/" target="_blank" rel="noreferrer">
              <span><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></span>
              <div>
                <h2>LinkedIn</h2>
                <p>joao-marcos-quintiliano-dos-santos</p>
              </div>
            </a>
            <a class="contact-option" href="https://wa.me/5513981624412" target="_blank" rel="noreferrer">
              <span><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
              <div>
                <h2>WhatsApp</h2>
                <p>13 981624412</p>
              </div>
            </a>
          </div>
        </section>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
