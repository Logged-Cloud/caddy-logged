<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Caddy Studio</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><text y='14' font-size='14'>🧩</text></svg>">
    @livewireStyles
    <style>
        html, body { height: 100%; margin: 0; background: #0f1012; }
        .cs-page { display: flex; flex-direction: column; height: 100vh; padding: 12px; box-sizing: border-box; gap: 10px; }
        .cs-head { color: #F0EDE5; font: 600 15px/1.2 ui-sans-serif, system-ui, sans-serif; display: flex; align-items: center; gap: 8px; }
        .cs-head small { color: #A3A099; font-weight: 400; }
        .cs-wrap { flex: 1; min-height: 0; }
    </style>
</head>
<body>
    <div class="cs-page">
        <div class="cs-head">🧩 Caddy Studio <small>· sandboxed demo · Apply targets a throwaway Caddy, never production</small></div>
        <div class="cs-wrap">
            @livewire('caddy-studio.caddy-builder')
        </div>
    </div>
    @livewireScripts
</body>
</html>
