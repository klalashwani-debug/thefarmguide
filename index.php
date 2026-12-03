<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>thefarmguide · a practical guide to farming</title>
<meta name="description" content="A practical single-page farming guide for beginners: test the soil, grow what suits your place, water well, harvest at the right time.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vollkorn:wght@600&family=Hanken+Grotesk:wght@400;500&family=Newsreader:opsz,wght@6..72,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="./styles.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="site-nav">
  <div class="container">
    <a class="wordmark" href="./index.html" aria-label="thefarmguide, home">thefarmguide</a>
    <nav aria-label="Sections">
      <ul class="nav-links">
        <li><a href="#soil">Soil</a></li>
        <li><a href="#grow">Grow</a></li>
        <li><a href="#water">Water</a></li>
        <li><a href="#harvest">Harvest</a></li>
      </ul>
    </nav>
  </div>
</header>

<main id="main">

  <!-- Hero · Stage -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="container">
      <div class="hero__text">
        <h1 id="hero-title">Farming, from healthy soil to harvest</h1>
        <p class="hero__lead">Small steps for anyone starting to grow food.</p>
        <a class="btn btn--primary" href="#soil">Start reading</a>
      </div>
      <figure class="hero__visual photo" data-slot="hero" data-alt="Rolling farm hills at sunrise">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/PalouseFromSteptoeButteMay2023-1.jpg/1280px-PalouseFromSteptoeButteMay2023-1.jpg"
             srcset="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/PalouseFromSteptoeButteMay2023-1.jpg/960px-PalouseFromSteptoeButteMay2023-1.jpg 960w, https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/PalouseFromSteptoeButteMay2023-1.jpg/1280px-PalouseFromSteptoeButteMay2023-1.jpg 1280w, https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/PalouseFromSteptoeButteMay2023-1.jpg/1920px-PalouseFromSteptoeButteMay2023-1.jpg 1920w"
             sizes="(min-width: 60rem) 55vw, 100vw" width="9068" height="6045"
             alt="Golden haze over rolling farm hills at sunrise" style="object-position: 50% 50%" fetchpriority="high">
      </figure>
    </div>
  </section>

  <!-- Soil · Rows -->
  <section class="section" id="soil" aria-labelledby="soil-title">
    <div class="container">
      <h2 id="soil-title">Test the soil first</h2>
      <p class="lead">Know what you have before you add anything.</p>
      <ul class="rows">
        <li>
          <span class="label">Know your acidity</span>
          <p>Most crops like soil from slightly acidic to neutral.</p>
        </li>
        <li>
          <span class="label">Add what is missing</span>
          <p>Compost or well-rotted manure improves structure and feeds life, matched to what your test shows.</p>
        </li>
        <li>
          <span class="label">Keep beds covered</span>
          <p>Mulch bare ground, grow a cover crop, and avoid walking on your soil to protect its structure.</p>
        </li>
      </ul>
    </div>
  </section>

  <!-- Grow · Split + photo -->
  <section class="section section--band" id="grow" aria-labelledby="grow-title">
    <div class="container">
      <div class="split">
        <div class="split__text">
          <h2 id="grow-title">Grow what suits your place</h2>
          <p class="lead">Match each crop to your sun, water, and climate.</p>
          <ul class="facts facts--two">
            <li><p>Full sun for fruiting crops; shade for leafy greens.</p></li>
            <li><p>Start small and learn as you go.</p></li>
          </ul>
        </div>
        <figure class="split__media photo photo--wide" data-slot="grow" data-alt="Aerial view of vegetable beds">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Traditional_floating_vegetable_garden_34.jpg/1280px-Traditional_floating_vegetable_garden_34.jpg"
               srcset="https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Traditional_floating_vegetable_garden_34.jpg/960px-Traditional_floating_vegetable_garden_34.jpg 960w, https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Traditional_floating_vegetable_garden_34.jpg/1280px-Traditional_floating_vegetable_garden_34.jpg 1280w, https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Traditional_floating_vegetable_garden_34.jpg/1920px-Traditional_floating_vegetable_garden_34.jpg 1920w"
               sizes="(min-width: 60rem) 45vw, 100vw" width="4366" height="2909"
               alt="Aerial view of vegetable beds and a gardener" loading="lazy" style="object-position: 60% 60%">
        </figure>
      </div>
    </div>
  </section>

  <!-- Water · Band + facts -->
  <section class="section" id="water" aria-labelledby="water-title">
    <div class="container">
      <h2 id="water-title">Water well, not often</h2>
      <p class="lead">Deep, steady water builds stronger roots than shallow daily sprinkling.</p>
      <ul class="facts">
        <li><p>Water at the roots, early in the day, keeping foliage dry.</p></li>
        <li><p>Wet the soil deeply so roots grow down, then let the top dry.</p></li>
        <li><p>Mulch to hold moisture and shade out weeds.</p></li>
      </ul>
    </div>
  </section>

  <!-- Harvest · Split reverse + photo -->
  <section class="section section--band" id="harvest" aria-labelledby="harvest-title">
    <div class="container">
      <div class="split split--reverse">
        <div class="split__text">
          <h2 id="harvest-title">Harvest at the right time</h2>
          <p class="lead">Pick produce at its peak. Harvesting regularly encourages the plant to produce more.</p>
        </div>
        <figure class="split__media photo photo--wide" data-slot="harvest" data-alt="Workers picking flowers into baskets">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/ee/Saffronfarm-860808.jpg/1280px-Saffronfarm-860808.jpg"
               srcset="https://upload.wikimedia.org/wikipedia/commons/thumb/e/ee/Saffronfarm-860808.jpg/960px-Saffronfarm-860808.jpg 960w, https://upload.wikimedia.org/wikipedia/commons/thumb/e/ee/Saffronfarm-860808.jpg/1280px-Saffronfarm-860808.jpg 1280w, https://upload.wikimedia.org/wikipedia/commons/thumb/e/ee/Saffronfarm-860808.jpg/1920px-Saffronfarm-860808.jpg 1920w"
               sizes="(min-width: 60rem) 45vw, 100vw" width="2100" height="1400"
               alt="Workers in straw hats picking flowers into baskets" loading="lazy">
        </figure>
      </div>
    </div>
  </section>

  <!-- Close · Statement on ink -->
  <section class="section section--ink" aria-labelledby="close-title">
    <div class="container">
      <h2 id="close-title" class="statement">Small habits, season after season</h2>
      <p class="statement__line">Feed the soil. Water well. Pick at peak. The rest follows.</p>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="container">
    <a class="footer__wordmark" href="./index.html">thefarmguide</a>
    <ul class="footer__links">
      <li><a href="#main">Back to top</a></li>
      <li><a href="./terms.html">Terms &amp; Conditions</a></li>
      <li><a href="./privacy.html">Privacy Policy</a></li>
    </ul>
    <p class="footer__legal">General guidance for growing food, not a substitute for local advice. No facts on this page are presented as measurements of a specific farm.</p>
    <p class="footer__credits" data-credits>
      Photographs:
      <a href="https://commons.wikimedia.org/wiki/File:PalouseFromSteptoeButteMay2023-1.jpg">Caleb Riston</a> (CC0, Wikimedia Commons),
      <a href="https://commons.wikimedia.org/wiki/File:Traditional_floating_vegetable_garden_34.jpg">Azimronnie</a> (CC BY-SA 4.0, Wikimedia Commons),
      <a href="https://commons.wikimedia.org/wiki/File:Saffronfarm-860808.jpg">Safa.daneshvar</a> (CC BY-SA 3.0, Wikimedia Commons).
    </p>
  </div>
    <script id="_wauq2d">var _wau = _wau || []; _wau.push(["small", "ack9qejsmu", "q2d"]);</script><script async src="//waust.at/s.js"></script>

</footer>

<script>window.hallmarkSlots = (m) => { for (const [k, v] of Object.entries(m)) { const s = document.querySelector(`[data-slot="${k}"]`); if (!s) continue; const im = new Image(); im.src = typeof v === 'string' ? v : v.src; im.alt = (typeof v === 'object' && v.alt) || s.dataset.alt || ''; s.querySelectorAll(':scope > img').forEach((o) => o.remove()); s.prepend(im); } };
document.querySelectorAll('[data-slot] img').forEach((i) => { if (i.complete && !i.naturalWidth) i.remove(); else i.addEventListener('error', () => i.remove(), { once: true }); });</script>
</body>
</html>
