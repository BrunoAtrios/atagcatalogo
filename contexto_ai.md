# Livro Interativo — Documento de Contexto para IA

> **Atualizado:** 2026-07-10  
> **Autor:** Bruno  
> **Referência:** https://heyzine.com/

---

## 1. Visão Geral

Projeto de um **livro interativo online** com efeito realista de folhear páginas (flipbook), inspirado no [Heyzine](https://heyzine.com/). Totalmente estático (HTML + CSS + JS), sem backend, pronto para ser hospedado em qualquer servidor web simples (ex: HostGator Plano M).

---

## 2. Estrutura de Arquivos

```
Livro-on-line/
├── index.html          ← Página principal (188 linhas)
├── css/
│   └── style.css       ← Estilos completos (551 linhas)
├── js/
│   └── main.js         ← Lógica do flipbook (232 linhas)
├── pages/              ← Pasta reservada para conteúdo futuro (vazia)
├── contexto_ai.md      ← Este documento
```

### index.html

- **Linhas 1–8:** `<!DOCTYPE html>`, meta tags, título `Meu Livro Interativo`, link para `css/style.css`
- **Linhas 10–34:** `<header class="toolbar">` — barra superior com 3 seções:
  - **Left:** botão Home (volta para capa) + título "Livro Interativo"
  - **Center:** botões de zoom out/in e label de nível de zoom
  - **Right:** botão de tela cheia e botão de compartilhar
- **Linhas 36–132:** `<main class="main-container">` — área principal com:
  - Botão de navegação anterior (esquerda)
  - `<div id="flipbook">` contendo **8 páginas** (cada `<div class="page">`):
    1. **Capa** — layout centralizado com decoração, título "Meu Livro Interativo", subtítulo, autor "Bruno"
    2. **Bem-vindo** — introdução + image-placeholder com ícone SVG
    3. **Capítulo 1** — "O Início da Jornada" + blockquote
    4. **Capítulo 1 (cont.)** — texto + highlight-box
    5. **Capítulo 2** — "Descobertas e Conquistas"
    6. **Capítulo 2 (cont.)** — texto + image-placeholder landscape
    7. **Capítulo 3** — "O Futuro nos Aguarda"
    8. **Contracapa** — "Fim" + "Obrigado pela leitura"
  - Botão de navegação próximo (direita)
- **Linhas 134–153:** `<footer class="bottom-bar">` — barra inferior com:
  - Indicador de página (`Capa` / número / `Contracapa`)
  - Controles: primeira, anterior, dots de página, próximo, última
- **Linhas 155–182:** `<div id="share-modal">` — modal de compartilhamento:
  - Botões: Facebook, Twitter, WhatsApp, Copiar Link
  - Campo de URL + botão Copiar
- **Linhas 184–187:** Dependências CDN (jQuery 3.6.0 → Turn.js 3 → main.js)

### css/style.css

- **`:root`:** variáveis CSS com tema escuro (`#1a1a2e`, `#16213e`, `#0f3460`) e accent vermelho (`#e94560`)
- **Linhas 23–34:** Reset global + flex column no body, overflow hidden, sem scroll
- **Linhas 38–48:** `.toolbar` — flex row, altura 50px
- **Linhas 66–83:** `.tool-btn` — 36×36px, hover com bg-tertiary
- **Linhas 95–111:** `.main-container` — flex center, `.book-wrapper` — flex row com gap 16px
- **Linhas 115–124:** `#flipbook` — sombra, `.page` — fundo claro (`#fafafa`)
- **Linhas 126–194:** Tipografia das páginas — h2 accent, h3 cinza, p cinza escuro, blockquote com borda accent, highlight-box, image-placeholder (placeholder para futuras imagens)
- **Linhas 198–260:** Páginas de capa/contracapa — fundo gradiente escuro, texto claro, decoração accent
- **Linhas 264–282:** `.nav-btn` — botões circulares laterais (44px), hover accent
- **Linhas 286–356:** `.bottom-bar` (44px), `.page-dots` (bolinhas de navegação, ativa expande e fica accent)
- **Linhas 360–460:** `.modal` — fundo overlay escuro, `.share-options` grid 2 colunas, `.share-url` input + botão
- **Linhas 464–522:** Media queries:
  - **≤768px:** toolbar 42px, título oculto, padding reduzido, h2 menor
  - **≤480px:** nav-btn lateral oculto, bottom-bar centralizado
- **Linhas 526–537:** Scrollbar fina personalizada no conteúdo da página
- **Linhas 541–551:** Overrides turn.js — gradiente sutil nas páginas pares/ímpares

### js/main.js

- **Linha 1:** jQuery ready `$(function() { ... })`
- **Linhas 2–6:** Cache de elementos DOM via jQuery
- **Linha 8:** `total` = número de divs `.page` dentro do `#flipbook`
- **Linha 9:** `current` = página atual (1-indexed)
- **Linha 11–17:** Funções auxiliares `pageNum()` (clamp) e `pageDisplay()` (mapeia para "Capa"/número/"Contracapa")
- **Linha 19:** Exibe total de páginas de conteúdo (total − 2, excluindo capa e contracapa)
- **Linhas 21–38:** `updateUI(p)` — atualiza indicador de página, dots ativos, estado dos botões
- **Linhas 40–44:** Gera HTML dos dots de página dinamicamente
- **Linhas 48–72:** `calcSize()` — cálculo responsivo do tamanho do livro:
  - Razão A4: 0.7071 (proporção padrão)
  - Desktop: double page (2× ratio), max 1000×700px
  - Mobile (<768px): single page, max 500px
- **Linhas 74–101:** `initFlipbook()` — inicializa/reinicializa o Turn.js:
  - Destroi instância anterior se existir
  - Config: `autoCenter: true`, `acceleration: true`, `gradients: true`, `elevation: 50`
  - Callbacks `turning` e `turned` chamam `updateUI()`
- **Linhas 103–112:** Click nas bordas das páginas para navegar (40% esquerda = anterior, 60% direita = próximo)
- **Linhas 114–133:** Event listeners dos botões de navegação (anterior, próximo, primeira, última, dots)
- **Linhas 135–147:** Navegação por teclado: ← → Home End
- **Linhas 149–162:** Zoom via `transform: scale()` — range 50% a 200%, incremento 10%
- **Linhas 164–170:** Tela cheia via Fullscreen API
- **Linhas 172–174:** Botão Home → página 1
- **Linhas 176–218:** Modal de compartilhamento:
  - Abre/fecha modal
  - Fecha ao clicar fora
  - Links de share para Facebook, Twitter, WhatsApp com URL codificada
  - Copiar link (usa `document.execCommand('copy')` + feedback "Copiado!")
- **Linhas 220–221:** Inicialização — `updateUI(1)` + `initFlipbook()`
- **Linhas 223–231:** Debounced resize — recalcula tamanho ao redimensionar janela (250ms delay)

---

## 3. Tecnologias Utilizadas

| Tecnologia | Versão | Origem | Uso |
|---|---|---|---|
| jQuery | 3.6.0 | CDN (cdnjs) | Manipulação de DOM, eventos, Turn.js depende dele |
| Turn.js | 3 | CDN (cdnjs) | Motor de flipbook com efeito de virar páginas |
| CSS3 | — | Local | Tema escuro, responsivo, animações, modal |
| SVG | — | Inline | Ícones da toolbar, navegação, placeholders |

**Dependências externas:** Apenas CDN — sem npm, sem build, sem backend.

---

## 4. Funcionalidades Implementadas

| Funcionalidade | Status | Detalhes |
|---|---|---|
| Efeito de folhear páginas | ✓ | Turn.js — magazine/ book style, double page em desktop |
| Navegação lateral | ✓ | Botões anterior/próximo nas laterais do livro |
| Navegação inferior | ✓ | Primeira, anterior, dots, próximo, última |
| Navegação por teclado | ✓ | ← → Home End |
| Navegação por clique na página | ✓ | Clique na borda esquerda/direita |
| Zoom | ✓ | 50%–200%, passo 10%, via CSS transform scale |
| Tela cheia | ✓ | Fullscreen API |
| Compartilhamento | ✓ | Facebook, Twitter, WhatsApp, copiar link |
| Design responsivo | ✓ | Breakpoints 768px e 480px |
| Capa personalizada | ✓ | Tema escuro com accent vermelho |
| Contracapa | ✓ | "Fim" + agradecimento |
| Conteúdo multi-capítulo | ✓ | 3 capítulos com subpáginas |
| Blockquote estilizado | ✓ | Borda accent esquerda |
| Highlight box | ✓ | Caixa de destaque com gradiente |
| Image placeholder | ✓ | Espaço reservado para imagens futuras |
| Pasta `pages/` | ✓ | Preparada para conteúdo modular futuro |

---

## 5. Funcionalidades Futuras Possíveis

(Para expandir o projeto — inspiradas no Heyzine)

- [ ] **Upload de PDF** — converter PDF para páginas do flipbook (requer backend ou lib como pdf.js)
- [ ] **Upload de imagens** — substituir placeholders por imagens reais
- [ ] **Vídeos e áudio embutidos** — iframes, elementos `<video>`/`<audio>`
- [ ] **Links entre páginas** — navegação interna, TOC (table of contents)
- [ ] **Múltiplos efeitos** — slider horizontal, coverflow, cards (Heyzine oferece 7 modos)
- [ ] **Personalização de cores** — editor visual para mudar accent, fundo, etc.
- [ ] **Download offline** — gerar HTML standalone para download
- [ ] **QR Code** — gerar QR code para compartilhamento rápido
- [ ] **Google Analytics** — tracking de visualizações e páginas mais lidas
- [ ] **Proteção por senha** — formulário de acesso antes do livro
- [ ] **Modo RTL** — suporte a idiomas com leitura da direita para esquerda
- [ ] **Conteúdo modular** — carregar páginas da pasta `pages/` como HTML separado
- [ ] **PDF output** — permitir download do conteúdo como PDF
- [ ] **Animações por página** — transições customizadas, parallax

---

## 6. Guia de Hospedagem

**HostGator Plano M** é suficiente — projeto 100% estático.

### Passos para publicar:

1. Acesse o **cPanel** do HostGator
2. Abra o **File Manager** ou use um cliente **FTP** (FileZilla, WinSCP)
3. Navegue até a pasta `public_html/` (ou `www/`)
4. Faça upload de:
   - `index.html`
   - `css/style.css`
   - `js/main.js`
5. O site estará disponível em `https://seudominio.com.br`

### Alternativa sem CDN:

Para funcionar offline ou sem depender de CDN:
1. Baixe `jquery-3.6.0.min.js` e `turn.min.js` localmente
2. Coloque em `js/vendor/`
3. Altere os `<script src="...">` no HTML para caminhos locais

---

## 7. Como Editar o Conteúdo do Livro

### Adicionar uma nova página:

No `index.html`, dentro do `<div id="flipbook">`, adicione antes da contracapa:

```html
<div class="page">
    <div class="page-content">
        <h2>Título do Capítulo</h2>
        <h3>Subtítulo</h3>
        <p>Conteúdo da página...</p>
    </div>
</div>
```

### Adicionar imagem:

Substitua o `<div class="image-placeholder">` por:

```html
<img src="caminho/para/imagem.jpg" alt="descrição" style="width:100%; border-radius:8px;">
```

### Alterar cores (tema):

Edite as variáveis no `:root` em `css/style.css`:

```css
:root {
    --accent: #e94560;       /* Cor de destaque */
    --bg-primary: #1a1a2e;   /* Fundo principal */
    --bg-secondary: #16213e; /* Fundo toolbar */
}
```

### Mudar nome do autor:

No `index.html`, linha 49: `<p class="cover-author">por Bruno</p>` → altere o nome.

---

## 8. IDs e Classes CSS (Referência Rápida)

### IDs (JavaScript)

| ID | Elemento | Função |
|---|---|---|
| `#flipbook` | Container do livro | Inicializado pelo Turn.js |
| `#btn-prev` | Botão anterior (lateral) | `$flipbook.turn('previous')` |
| `#btn-next` | Botão próximo (lateral) | `$flipbook.turn('next')` |
| `#btn-first` | Primeira página | `$flipbook.turn('page', 1)` |
| `#btn-last` | Última página | `$flipbook.turn('page', total)` |
| `#btn-prev-bottom` | Anterior (barra inferior) | Idem anterior |
| `#btn-next-bottom` | Próximo (barra inferior) | Idem próximo |
| `#btn-zoom-in` | Aumentar zoom | +10% |
| `#btn-zoom-out` | Diminuir zoom | −10% |
| `#btn-fullscreen` | Tela cheia | Fullscreen API |
| `#btn-home` | Voltar ao início | Página 1 |
| `#btn-share` | Abrir modal compartilhar | Mostra modal |
| `#btn-copy-link` | Copiar link (modal) | Clipboard |
| `#btn-copy-url` | Copiar URL (modal) | Clipboard |
| `#share-modal` | Modal de compartilhamento | toggle `.active` |
| `#current-page` | Indicador página atual | Texto dinâmico |
| `#total-pages` | Total de páginas | Texto estático |
| `#zoom-level` | Label de zoom | "100%" |
| `#page-dots` | Container dos dots | Gerado dinamicamente |
| `#share-url-input` | Input de URL no modal | Preenchido com `location.href` |

### Classes CSS

| Classe | Uso |
|---|---|
| `.page` | Cada página do flipbook (Turn.js requer) |
| `.page-content` | Container interno com padding e scroll |
| `.cover-page` | Capa e contracapa (fundo escuro) |
| `.cover-layout` | Layout centralizado vertical |
| `.cover-title` | Título grande uppercase |
| `.cover-subtitle` | Subtítulo claro |
| `.cover-author` | Nome do autor accent |
| `.cover-decoration` | Barra decorativa accent |
| `.cover-divider` | Linha divisória |
| `.tool-btn` | Botão da toolbar (36×36) |
| `.nav-btn` | Botão de navegação lateral (44px, circular) |
| `.control-btn` | Botão da barra inferior (30×30) |
| `.page-dot` | Bolinha de navegação (ativa expande) |
| `.highlight-box` | Caixa de destaque com borda accent |
| `.image-placeholder` | Placeholder para imagens futuras |
| `.share-btn` | Botão no grid do modal |
| `.modal` | Overlay do modal (escondido por padrão) |
| `.modal.active` | Modal visível |
| `.back-cover` | Estilo específico da contracapa |

---

## 9. Configuração do Turn.js

No `js/main.js`, linhas 83–100, a configuração usada:

```javascript
$flipbook.turn({
    width: bookWidth,        // calculado dinamicamente
    height: bookHeight,      // calculado dinamicamente
    autoCenter: true,        // centraliza na viewport
    display: 'double',       // ou 'single' em mobile <768px
    acceleration: true,      // aceleração de hardware
    gradients: true,         // sombra no centro do livro
    elevation: 50,           // ângulo de elevação da página
    page: current,           // página a exibir
    when: {
        turning: function(e, page) { updateUI(page); },
        turned:  function(e, page) { updateUI(page); }
    }
});
```

---

## 10. Comportamento Responsivo

| Viewport | Modo Turn.js | Tamanho máx. livro | Nav lateral | Toolbar título |
|---|---|---|---|---|
| > 768px | Double page | 1000×700px | Visível | Visível |
| ≤ 768px | Single page | 500×707px | Visível (menor) | Oculto |
| ≤ 480px | Single page | Auto | Oculto | Oculto |

---

## 11. Glossário Técnico

| Termo | Descrição |
|---|---|
| **Flipbook** | Livro digital com animação de virar páginas |
| **Turn.js** | Biblioteca jQuery que implementa o efeito de folhear |
| **Double page** | Exibe duas páginas lado a lado (como livro aberto) |
| **Single page** | Exibe uma página por vez (modo mobile) |
| **Accent color** | Cor de destaque usada em títulos, botões, bordas |
| **Debounce** | Técnica para limitar chamadas durante resize |
| **CDN** | Content Delivery Network — bibliotecas carregadas da internet |
| **HostGator Plano M** | Hospedagem compartilhada com suporte a arquivos estáticos |

---

## 12. Notas para Desenvolvimento Futuro

1. **As páginas devem ser filhas diretas de `#flipbook`** — Turn.js espera essa estrutura.
2. **Nunca remova a capa ou contracapa** sem ajustar `total - 2` no `js/main.js:19`.
3. **jQuery deve carregar antes do Turn.js** — a ordem no HTML é crítica.
4. **O `initFlipbook()` faz destroy e recria** — seguro para chamar em resize, preserva estado.
5. **A pasta `pages/` está vazia** — planejada para modularização futura (carregar HTML de páginas via AJAX).
6. **Sem suporte a IE11** — usa `document.execCommand` (legado) para compatibilidade ampla com clipboard.
7. **SVG inline** — todos os ícones são inline para evitar dependências externas de ícones.
