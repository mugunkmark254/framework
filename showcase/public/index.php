<?php
declare(strict_types=1);

$components = [
    ['Application', 'Application lifecycle and service coordination', 'Core'],
    ['Router', 'Route registration, matching and parameter handling', 'Core'],
    ['Container', 'Dependency resolution and service bindings', 'Core'],
    ['HTTP', 'Request and response primitives', 'Core'],
    ['Middleware', 'Composable request and response pipeline', 'Core'],
    ['Authentication', 'Session-based identity and authentication', 'Security'],
    ['Query Builder', 'Structured database query construction', 'Database'],
    ['Validator', 'Reusable input validation rules', 'Validation'],
    ['Testing', 'Tools and test coverage for framework behaviour', 'Quality'],
];

$groups = [
    ['Application layer', 'Receives an HTTP request and coordinates the application lifecycle.', ['Application', 'Router']],
    ['HTTP layer', 'Carries request data and builds consistent responses.', ['Request', 'Response']],
    ['Cross-cutting services', 'Provides shared services and request processing.', ['Container', 'Middleware']],
    ['Data and input', 'Supports database queries and input validation.', ['Query Builder', 'Validator']],
];

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b1020">
  <meta name="description" content="Explore Taydence Framework: a lightweight PHP framework built from scratch, with clear architecture and practical components.">
  <title>Taydence Framework — Developer Preview</title>
  <style>
    :root{color-scheme:dark;--bg:#0b1020;--panel:#111a2d;--panel2:#151f35;--line:#26334c;--text:#edf3ff;--muted:#9aabc5;--cyan:#64d8e8;--blue:#829cff;--green:#72d6a1;--amber:#f2c879}
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:radial-gradient(ellipse at 80% -10%,#1a3151 0,transparent 38%),var(--bg);color:var(--text);font:15px/1.6 Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,sans-serif}
    a{color:inherit;text-decoration:none}.wrap{width:min(1160px,calc(100% - 40px));margin:auto}
    .top{height:72px;border-bottom:1px solid #ffffff12;display:flex;align-items:center;justify-content:space-between;gap:20px}
    .brand{display:flex;align-items:center;gap:12px;font-weight:750;letter-spacing:.2px}.mark{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--cyan),var(--blue));display:grid;place-items:center;color:#081321;font-weight:900}
    nav{display:flex;gap:24px;color:var(--muted);font-size:13px}nav a:hover,.textlink:hover{color:var(--cyan)}
    .hero{padding:78px 0 58px;display:grid;grid-template-columns:1.15fr .85fr;gap:48px;align-items:center}
    .eyebrow{color:var(--cyan);font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase}
    h1{font-size:clamp(42px,6vw,68px);line-height:1.04;letter-spacing:-2.8px;margin:18px 0}
    .gradient{background:linear-gradient(90deg,#eaf8ff,var(--cyan),#9aaeff);-webkit-background-clip:text;background-clip:text;color:transparent}
    .lead{font-size:17px;color:var(--muted);max-width:590px;line-height:1.8}
    .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}.btn{display:inline-flex;align-items:center;justify-content:center;padding:11px 16px;border:1px solid var(--line);border-radius:9px;font-weight:700;font-size:13px}.btn.primary{background:var(--cyan);color:#071522;border-color:var(--cyan)}.btn:hover{transform:translateY(-1px)}
    .terminal{background:#080d19;border:1px solid #2a3b57;border-radius:15px;overflow:hidden;box-shadow:0 24px 80px #0007}
    .termhead{padding:13px 16px;border-bottom:1px solid #ffffff12;display:flex;gap:7px;align-items:center;color:var(--muted);font-size:11px}.dot{width:8px;height:8px;border-radius:50%;background:#52617a}
    pre{padding:20px;margin:0;white-space:pre-wrap;overflow-wrap:anywhere;color:#b8c9e5;font:12px/2 ui-monospace,SFMono-Regular,Consolas,monospace}
    .cyan{color:var(--cyan)}.green{color:var(--green)}.purple{color:#b4a6ff}
    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:4px 0 62px}.stat{padding:18px;background:#111a2dbb;border:1px solid var(--line);border-radius:12px}.stat strong{display:block;font-size:21px}.stat span{color:var(--muted);font-size:12px}
    section{padding:34px 0 48px}.sectionhead{display:flex;justify-content:space-between;gap:20px;align-items:end;margin-bottom:22px}h2{font-size:26px;letter-spacing:-.7px;margin:6px 0}.sub{color:var(--muted);margin:0;max-width:650px}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.card{background:linear-gradient(145deg,#141f34,#101829);border:1px solid var(--line);border-radius:13px;padding:20px}.card h3{margin:8px 0 5px;font-size:16px}.card p{margin:0;color:var(--muted);font-size:13px}.tag{display:inline-block;border:1px solid #34506b;border-radius:30px;padding:3px 8px;color:var(--cyan);font-size:10px;font-weight:750;letter-spacing:.5px}
    .architecture{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}.layer{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:17px;min-height:155px}.layer .num{color:var(--cyan);font-size:11px;font-weight:800}.layer h3{font-size:15px;margin:9px 0}.layer p{font-size:12px;color:var(--muted);margin:0}.component-list{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}.component{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:13px 15px;background:var(--panel);border:1px solid var(--line);border-radius:10px}.component strong{font-size:13px}.component small{display:block;color:var(--muted);font-size:11px}.status{font-size:10px;color:var(--green);white-space:nowrap}
    .demo{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:center;background:linear-gradient(120deg,#14243b,#111a2d);border:1px solid #30435f;border-radius:16px;padding:28px}.demo h2{margin-top:8px}.demo p{color:var(--muted)}.demo-panel{border:1px solid #354660;border-radius:12px;padding:16px;background:#0c1424}.demo-row{display:flex;justify-content:space-between;padding:11px 2px;border-bottom:1px solid #ffffff12;font-size:12px}.demo-row:last-child{border:0}.pill{color:var(--green);background:#1b4937;padding:3px 8px;border-radius:20px;font-size:10px}
    footer{margin-top:45px;padding:24px 0;border-top:1px solid #ffffff12;color:var(--muted);font-size:12px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
    @media(max-width:800px){.hero{grid-template-columns:1fr;padding-top:54px;gap:28px}.grid{grid-template-columns:repeat(2,1fr)}.architecture{grid-template-columns:repeat(2,1fr)}.demo{grid-template-columns:1fr}}
    @media(max-width:560px){.wrap{width:min(100% - 28px,1160px)}nav{gap:12px;font-size:11px}.top{height:62px}.hero{padding:42px 0}.stats{gap:8px;margin-bottom:38px}.stat{padding:13px}.stat strong{font-size:17px}.stat span{font-size:10px}.grid,.architecture,.component-list{grid-template-columns:1fr}.sectionhead{display:block}.sectionhead .sub{margin-top:8px}h1{letter-spacing:-1.8px}.demo{padding:20px}}
  </style>
</head>
<body>
<header class="top wrap">
  <a class="brand" href="#"><span class="mark">T</span><span>Taydence <span style="color:var(--cyan)">Framework</span></span></a>
  <nav aria-label="Main navigation"><a href="#architecture">Architecture</a><a href="#components">Components</a><a href="#demo">Demo</a><a href="https://github.com/mugunkmark254/framework" target="_blank" rel="noreferrer">GitHub ↗</a></nav>
</header>
<main class="wrap">
  <section class="hero">
    <div>
      <div class="eyebrow">Developer preview · PHP 8.2+</div>
      <h1>Build with clarity.<br><span class="gradient">Understand every layer.</span></h1>
      <p class="lead">Taydence is a lightweight PHP framework built from the ground up. Its goal is simple: make the foundations understandable, the components practical, and extension possible without hiding the engineering.</p>
      <div class="actions"><a class="btn primary" href="#components">Explore components</a><a class="btn" href="https://github.com/mugunkmark254/framework" target="_blank" rel="noreferrer">View source on GitHub ↗</a></div>
    </div>
    <div class="terminal" aria-label="Example PHP route">
      <div class="termhead"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span style="margin-left:8px">routes.php</span></div>
      <pre><span class="purple">&lt;?php</span>

$app-&gt;get(<span class="green">'/hello/{name}'</span>,
    <span class="cyan">function</span> (Request $request, <span class="cyan">string</span> $name) {
        <span class="cyan">return</span> <span class="green">'Hello '</span> . $name;
    }
);

<span class="muted">// Small pieces. Explicit behaviour.</span></pre>
    </div>
  </section>

  <div class="stats">
    <div class="stat"><strong>PHP 8.2+</strong><span>Runtime target</span></div>
    <div class="stat"><strong>Modular core</strong><span>Independent framework components</span></div>
    <div class="stat"><strong>Open source</strong><span>MIT-licensed repository</span></div>
  </div>

  <section id="architecture">
    <div class="sectionhead"><div><div class="eyebrow">How it fits together</div><h2>Architecture at a glance</h2></div><p class="sub">A simple mental model for following a request through the framework. This is an architectural guide, not a claim that every layer is already feature-complete.</p></div>
    <div class="architecture">
      <?php foreach ($groups as $i => [$title, $description, $items]): ?>
      <article class="layer"><div class="num">0<?= $i + 1 ?> / LAYER</div><h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p><p style="margin-top:12px;color:var(--cyan)"><?= htmlspecialchars(implode(' · ', $items), ENT_QUOTES, 'UTF-8') ?></p></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="components">
    <div class="sectionhead"><div><div class="eyebrow">Inside the framework</div><h2>Component catalogue</h2></div><p class="sub">A guided index of the main areas currently represented in the codebase. Documentation and hands-on examples will grow alongside implementation.</p></div>
    <div class="component-list">
      <?php foreach ($components as [$name, $description, $category]): ?>
      <article class="component"><div><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></small></div><span class="status"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="demo">
    <div class="demo">
      <div><div class="eyebrow">Next milestone</div><h2>A real application, built on Taydence</h2><p>The next stage is an inventory application that exercises routing, authentication, validation, database access and middleware through real workflows. This panel is a preview of the direction; the application is not yet connected.</p><a class="btn" href="https://github.com/mugunkmark254/framework" target="_blank" rel="noreferrer">Follow development ↗</a></div>
      <div class="demo-panel"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px"><strong style="font-size:13px">Inventory workspace</strong><span class="pill">Planned demo</span></div><div class="demo-row"><span>Asset register</span><span>CRUD workflow</span></div><div class="demo-row"><span>Stock movements</span><span>Validation</span></div><div class="demo-row"><span>User access</span><span>Authentication</span></div><div class="demo-row"><span>Activity history</span><span>Database</span></div></div>
    </div>
  </section>
</main>
<footer class="wrap"><span>© <?= date('Y') ?> Taydence Framework · Built in the open.</span><span>Learning-first · Lightweight · Extensible</span></footer>
</body>
</html>
