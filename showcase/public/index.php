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
    .explorer{display:grid;grid-template-columns:.8fr 1.2fr;gap:14px}.explorer-map{display:grid;gap:9px}.layer-button{width:100%;text-align:left;display:grid;grid-template-columns:34px 1fr;column-gap:10px;align-items:center;padding:14px;background:var(--panel);border:1px solid var(--line);border-radius:10px;color:var(--text);cursor:pointer;font:inherit}.layer-button>span{grid-row:span 2;color:var(--cyan);font:700 11px ui-monospace,monospace}.layer-button strong{font-size:13px}.layer-button small{font-size:11px;color:var(--muted)}.layer-button.active{border-color:var(--cyan);background:#14283a;box-shadow:inset 3px 0 var(--cyan)}.layer-button:focus-visible{outline:2px solid var(--cyan);outline-offset:2px}.explorer-detail{background:linear-gradient(145deg,#141f34,#0e1728);border:1px solid #30435f;border-radius:13px;padding:22px;min-width:0}.detail-kicker,.detail-label{font-size:10px;font-weight:800;letter-spacing:1.5px;color:var(--cyan)}.explorer-detail h3{font-size:21px;margin:8px 0}.explorer-detail p{font-size:13px;color:var(--muted);line-height:1.8}.explorer-detail ul{padding-left:18px;color:#d5e2f5;font:12px/1.9 ui-monospace,monospace}.explorer-detail pre{margin:9px 0 15px;padding:13px;background:#080d19;border:1px solid #26334c;border-radius:8px;font-size:11px;line-height:1.8}.explorer-note{color:var(--muted);font-size:11px;margin-top:12px}
    .reference-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:13px}.reference-card{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:18px;min-width:0}.reference-card h3{margin:7px 0;font-size:17px}.reference-card p{color:var(--muted);font-size:12px}.reference-card pre{background:#080d19;border:1px solid var(--line);border-radius:8px;padding:12px;font-size:11px;line-height:1.8}.reference-card ul{padding-left:17px;color:#d5e2f5;font:11px/1.8 ui-monospace,monospace}.reference-card a{color:var(--cyan);font-size:11px}.reference-card .detail-label{margin-top:12px}
    @media(max-width:560px){.reference-grid{grid-template-columns:1fr}}
    .demo{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:center;background:linear-gradient(120deg,#14243b,#111a2d);border:1px solid #30435f;border-radius:16px;padding:28px}.demo h2{margin-top:8px}.demo p{color:var(--muted)}.demo-panel{border:1px solid #354660;border-radius:12px;padding:16px;background:#0c1424}.demo-row{display:flex;justify-content:space-between;padding:11px 2px;border-bottom:1px solid #ffffff12;font-size:12px}.demo-row:last-child{border:0}.pill{color:var(--green);background:#1b4937;padding:3px 8px;border-radius:20px;font-size:10px}
    footer{margin-top:45px;padding:24px 0;border-top:1px solid #ffffff12;color:var(--muted);font-size:12px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
    @media(max-width:800px){.hero{grid-template-columns:1fr;padding-top:54px;gap:28px}.grid{grid-template-columns:repeat(2,1fr)}.architecture{grid-template-columns:repeat(2,1fr)}.demo{grid-template-columns:1fr}}
    @media(max-width:560px){.wrap{width:min(100% - 28px,1160px)}nav{gap:12px;font-size:11px}.top{height:62px}.hero{padding:42px 0}.stats{gap:8px;margin-bottom:38px}.stat{padding:13px}.stat strong{font-size:17px}.stat span{font-size:10px}.grid,.architecture,.component-list{grid-template-columns:1fr}.sectionhead{display:block}.sectionhead .sub{margin-top:8px}h1{letter-spacing:-1.8px}.demo{padding:20px}}
  </style>
</head>
<body>
<header class="top wrap">
  <a class="brand" href="#"><span class="mark">T</span><span>Taydence <span style="color:var(--cyan)">Framework</span></span></a>
  <nav aria-label="Main navigation"><a href="#architecture">Architecture</a><a href="#components">Components</a><a href="#guides">Guides</a><a href="#demo">Demo</a><a href="https://github.com/mugunkmark254/framework" target="_blank" rel="noreferrer">GitHub ↗</a></nav>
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

  <section id="explorer">
    <div class="sectionhead"><div><div class="eyebrow">Explore the codebase</div><h2>Interactive architecture explorer</h2></div><p class="sub">Select a layer to see what it currently does and where its implementation lives in the repository.</p></div>
    <div class="explorer">
      <div class="explorer-map" role="tablist" aria-label="Framework architecture layers">
        <button class="layer-button active" type="button" role="tab" aria-selected="true" data-layer="application"><span>01</span><strong>Application & routing</strong><small>Entry point · dispatch</small></button>
        <button class="layer-button" type="button" role="tab" aria-selected="false" data-layer="http"><span>02</span><strong>HTTP foundation</strong><small>Request · response</small></button>
        <button class="layer-button" type="button" role="tab" aria-selected="false" data-layer="middleware"><span>03</span><strong>Middleware pipeline</strong><small>Request processing</small></button>
        <button class="layer-button" type="button" role="tab" aria-selected="false" data-layer="services"><span>04</span><strong>Core services</strong><small>Container · configuration</small></button>
        <button class="layer-button" type="button" role="tab" aria-selected="false" data-layer="features"><span>05</span><strong>Application features</strong><small>Auth · validation · database</small></button>
      </div>
      <article class="explorer-detail" role="tabpanel" aria-live="polite">
        <div class="detail-kicker" id="detail-kicker">LAYER 01 · REQUEST LIFECYCLE</div>
        <h3 id="detail-title">Application & routing</h3>
        <p id="detail-copy">Application owns the main lifecycle: it creates core services, registers routes and middleware, captures a request, then dispatches it through the middleware pipeline to the router.</p>
        <div class="detail-label">SOURCE FILES</div>
        <ul id="detail-files"><li><code>src/Application.php</code></li><li><code>src/Router.php</code></li></ul>
        <div class="detail-label">CURRENT API</div>
        <pre id="detail-code">$app->get('/hello/{name}', $handler);
$app->post('/items', $handler);
$response = $app->handle($request);</pre>
        <a class="textlink" id="detail-link" href="https://github.com/mugunkmark254/framework/tree/main/src" target="_blank" rel="noreferrer">Browse implementation on GitHub ↗</a>
      </article>
    </div>
    <p class="explorer-note">The explorer reflects the current source tree, not a promise of features that have not been implemented. Click each layer to inspect it.</p>
  </section>

  <section id="components">
    <div class="sectionhead"><div><div class="eyebrow">Inside the framework</div><h2>Component catalogue</h2></div><p class="sub">A guided index of the main areas currently represented in the codebase. Documentation and hands-on examples will grow alongside implementation.</p></div>
    <div class="component-list">
      <?php foreach ($components as [$name, $description, $category]): ?>
      <article class="component"><div><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></small></div><span class="status"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="documentation">
    <div class="sectionhead"><div><div class="eyebrow">Learn the building blocks</div><h2>Component documentation</h2></div><p class="sub">A practical reference to selected components, using their current public methods and implementation. Select a source link to inspect the real code.</p></div>
    <div class="reference-grid">
      <article class="reference-card"><span class="tag">CORE SERVICE</span><h3>Container</h3><p>Resolves dependencies through explicit factories, shared instances and constructor type hints.</p><div class="detail-label">PUBLIC METHODS</div><ul><li>bind(string $abstract, callable $factory): void</li><li>singleton(string $abstract, callable $factory): void</li><li>instance(string $abstract, mixed $instance): void</li><li>make(string $class): mixed</li></ul><div class="detail-label">EXAMPLE</div><pre>$container = new Container();
$container->singleton(Cache::class, fn () => new Cache());
$cache = $container->make(Cache::class);</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Container.php" target="_blank" rel="noreferrer">Read Container source ↗</a></article>
      <article class="reference-card"><span class="tag">CORE SERVICE</span><h3>Config</h3><p>Reads configuration arrays, supports dot-notation keys and loads PHP configuration files that return arrays.</p><div class="detail-label">PUBLIC METHODS</div><ul><li>get(string $key, mixed $default = null): mixed</li><li>has(string $key): bool</li><li>all(): array</li><li>fromFile(string $path): Config</li></ul><div class="detail-label">EXAMPLE</div><pre>$config = Config::fromFile(__DIR__ . '/config.php');
$host = $config->get('database.host', 'localhost');</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Config.php" target="_blank" rel="noreferrer">Read Config source ↗</a></article>
      <article class="reference-card"><span class="tag">CORE SERVICE</span><h3>Env</h3><p>Reads key/value environment data and casts basic booleans, nulls and numeric values.</p><div class="detail-label">PUBLIC METHODS</div><ul><li>get(string $key, mixed $default = null): mixed</li><li>has(string $key): bool</li><li>fromFile(string $path): Env</li></ul><div class="detail-label">EXAMPLE</div><pre>$env = Env::fromFile(__DIR__ . '/.env');
$debug = $env->get('APP_DEBUG', false);</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Env.php" target="_blank" rel="noreferrer">Read Env source ↗</a></article>
      <article class="reference-card"><span class="tag">VALIDATION</span><h3>Validator</h3><p>Validates input against supported rules. Successful validation returns the input data; failures throw ValidationException.</p><div class="detail-label">SUPPORTED RULES</div><ul><li>required · nullable · string · integer</li><li>numeric · email · min · max · in</li><li>validate(array $rules): array</li><li>fails(): bool · errors(): array</li></ul><div class="detail-label">EXAMPLE</div><pre>$validator = new Validator($input);
$valid = $validator->validate([
  'email' => 'required|email',
  'age' => 'nullable|integer|min:18',
]);</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Validation/Validator.php" target="_blank" rel="noreferrer">Read Validator source ↗</a></article>
      <article class="reference-card"><span class="tag">DATABASE</span><h3>Query Builder</h3><p>Builds PDO-backed SELECT, INSERT, UPDATE and DELETE statements with bound values and identifier checks. DELETE requires a WHERE condition.</p><div class="detail-label">PUBLIC METHODS</div><ul><li>select(), where(), orderBy(), limit(), offset()</li><li>get(): array · first(): ?array</li><li>insert(array $data): int · update(array $data): int</li><li>delete(): int</li></ul><div class="detail-label">EXAMPLE</div><pre>$user = $database->table('users')
    ->where('email', '=', $email)
    ->first();</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Database/QueryBuilder.php" target="_blank" rel="noreferrer">Read Query Builder source ↗</a></article>
      <article class="reference-card"><span class="tag">SECURITY</span><h3>Authenticator</h3><p>Provides session-based authentication against a configured users table. Password verification uses password_verify and successful login regenerates the session ID.</p><div class="detail-label">PUBLIC METHODS</div><ul><li>attempt(string $identifier, string $password): bool</li><li>check(): bool · user(): ?array</li><li>logout(): void</li><li>hashPassword(string $password): string</li></ul><div class="detail-label">EXAMPLE</div><pre>$auth = $app->auth();
if ($auth->attempt($email, $password)) {
    $user = $auth->user();
}</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Auth/Authenticator.php" target="_blank" rel="noreferrer">Read Authenticator source ↗</a></article>
    </div>
    <p class="explorer-note">These are reference examples, not complete standalone applications. The documentation describes the current codebase and will expand as components mature.</p>
  </section>

  <section id="guides">
    <div class="sectionhead"><div><div class="eyebrow">From concept to working code</div><h2>Your first Taydence route</h2></div><p class="sub">A short, source-aligned walkthrough using the framework's current application entry point and HTTP APIs.</p></div>
    <div class="reference-grid">
      <article class="reference-card"><span class="tag">STEP 01</span><h3>Boot the application</h3><p>Install dependencies, create the public entry point and load Composer's autoloader. The framework's example application starts from <code>public/index.php</code>.</p><pre>require dirname(__DIR__) . '/vendor/autoload.php';

use Taydence\\Application;

$app = new Application();</pre><a href="https://github.com/mugunkmark254/framework/blob/main/public/index.php" target="_blank" rel="noreferrer">Inspect the current entry point ↗</a></article>
      <article class="reference-card"><span class="tag">STEP 02</span><h3>Register a route</h3><p>Register a GET route with a callable. The router passes the Request first, followed by any dynamic route parameters in path order.</p><pre>use Taydence\\Http\\Request;

$app->get('/hello/{name}',
    function (Request $request, string $name) {
        return 'Hello ' . $name;
    }
);</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Router.php" target="_blank" rel="noreferrer">Inspect route dispatch ↗</a></article>
      <article class="reference-card"><span class="tag">STEP 03</span><h3>Return a response</h3><p>A route may return a string or a Response object. Use the JSON factory when returning structured data and an appropriate HTTP status.</p><pre>use Taydence\\Http\\Response;

$app->get('/api/status',
    fn () => Response::json([
        'status' => 'ok',
    ])
);</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Http/Response.php" target="_blank" rel="noreferrer">Inspect response handling ↗</a></article>
      <article class="reference-card"><span class="tag">STEP 04</span><h3>Run the application</h3><p>Call run() after registering middleware and routes. It captures the incoming HTTP request, dispatches it and sends the resulting response.</p><pre>$app->get('/hello/{name}', $handler);

// Register routes and middleware above.
$app->run();</pre><a href="https://github.com/mugunkmark254/framework/blob/main/src/Application.php" target="_blank" rel="noreferrer">Inspect the application lifecycle ↗</a></article>
    </div>
    <p class="explorer-note">Local development: from the repository root, run <code>composer install</code>, then <code>php -S 127.0.0.1:8000 -t public</code>. Open <code>http://127.0.0.1:8000/hello/Mark</code>. This walkthrough describes the current GET/POST router; it does not imply support for other HTTP verbs.</p>
  </section>

  <section id="demo">
    <div class="demo">
      <div><div class="eyebrow">Next milestone</div><h2>A real application, built on Taydence</h2><p>The next stage is an inventory application that exercises routing, authentication, validation, database access and middleware through real workflows. This panel is a preview of the direction; the application is not yet connected.</p><a class="btn" href="https://github.com/mugunkmark254/framework" target="_blank" rel="noreferrer">Follow development ↗</a></div>
      <div class="demo-panel"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px"><strong style="font-size:13px">Inventory workspace</strong><span class="pill">Planned demo</span></div><div class="demo-row"><span>Asset register</span><span>CRUD workflow</span></div><div class="demo-row"><span>Stock movements</span><span>Validation</span></div><div class="demo-row"><span>User access</span><span>Authentication</span></div><div class="demo-row"><span>Activity history</span><span>Database</span></div></div>
    </div>
  </section>
</main>
<footer class="wrap"><span>© <?= date('Y') ?> Taydence Framework · Built in the open.</span><span>Learning-first · Lightweight · Extensible</span></footer>

<script>
(() => {
  const layers = {
    application: {
      kicker: 'LAYER 01 · REQUEST LIFECYCLE',
      title: 'Application & routing',
      copy: 'Application owns the main lifecycle: it creates core services, registers routes and middleware, captures a request, then dispatches it through the middleware pipeline to the router.',
      files: ['src/Application.php', 'src/Router.php'],
      code: "$app->get('/hello/{name}', $handler);\n$app->post('/items', $handler);\n$response = $app->handle($request);",
      path: 'src'
    },
    http: {
      kicker: 'LAYER 02 · HTTP PRIMITIVES',
      title: 'HTTP foundation',
      copy: 'Request holds the HTTP method, path, query values and submitted body. Response carries content, status and headers, and can emit JSON responses.',
      files: ['src/Http/Request.php', 'src/Http/Response.php'],
      code: "$request = Request::capture();\n$response = Response::json(['ok' => true]);\n$response->send();",
      path: 'src/Http'
    },
    middleware: {
      kicker: 'LAYER 03 · REQUEST PIPELINE',
      title: 'Middleware pipeline',
      copy: 'Application sends each request through MiddlewarePipeline before the router. Middleware can inspect a request, pass it onward, or return a response early.',
      files: ['src/Http/MiddlewarePipeline.php', 'src/Http/MiddlewareInterface.php', 'src/Application.php'],
      code: "$app->middleware($middleware);\n$response = $app->handle($request);",
      path: 'src/Http'
    },
    services: {
      kicker: 'LAYER 04 · DEPENDENCY MANAGEMENT',
      title: 'Container & configuration',
      copy: 'Application creates a dependency container and registers shared Env and Config instances. It exposes binding, singleton, instance and make methods for application services.',
      files: ['src/Application.php', 'src/Container.php', 'src/Config.php', 'src/Env.php'],
      code: "$app->bind(Service::class, $factory);\n$app->singleton(Cache::class, $factory);\n$service = $app->make(Service::class);",
      path: 'src'
    },
    features: {
      kicker: 'LAYER 05 · APPLICATION CAPABILITIES',
      title: 'Authentication, validation & data',
      copy: 'The current source includes session-based authentication, a reusable validator and a PDO-backed query builder. These are framework building blocks; the showcase inventory application is still to be integrated.',
      files: ['src/Auth/Authenticator.php', 'src/Validation/Validator.php', 'src/Database/QueryBuilder.php'],
      code: "$app->auth();\n$app->validate($input, ['email' => 'required|email']);\n$query->where('id', '=', 1)->first();",
      path: 'src'
    }
  };
  const buttons = Array.from(document.querySelectorAll('.layer-button'));
  const fields = {
    kicker: document.getElementById('detail-kicker'),
    title: document.getElementById('detail-title'),
    copy: document.getElementById('detail-copy'),
    files: document.getElementById('detail-files'),
    code: document.getElementById('detail-code'),
    link: document.getElementById('detail-link')
  };
  function selectLayer(key) {
    const item = layers[key];
    if (!item) return;
    buttons.forEach(button => {
      const active = button.dataset.layer === key;
      button.classList.toggle('active', active);
      button.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    fields.kicker.textContent = item.kicker;
    fields.title.textContent = item.title;
    fields.copy.textContent = item.copy;
    fields.files.replaceChildren(...item.files.map(file => {
      const li = document.createElement('li');
      const code = document.createElement('code');
      code.textContent = file;
      li.append(code);
      return li;
    }));
    fields.code.textContent = item.code;
    fields.link.href = 'https://github.com/mugunkmark254/framework/tree/main/' + item.path;
  }
  buttons.forEach((button, index) => {
    button.addEventListener('click', () => selectLayer(button.dataset.layer));
    button.addEventListener('keydown', event => {
      if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;
      event.preventDefault();
      const next = (index + (event.key === 'ArrowDown' ? 1 : -1) + buttons.length) % buttons.length;
      buttons[next].focus();
      selectLayer(buttons[next].dataset.layer);
    });
  });
})();
</script>
\n</body>
</html>
