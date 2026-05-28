<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $module }} Module</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 4rem auto; padding: 0 1rem; color: #1b1b18; }
        .badge { display: inline-block; background: #e8f5e9; color: #2e7d32; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.875rem; }
    </style>
</head>
<body>
    <p class="badge">Module active</p>
    <h1>{{ $module }}</h1>
    <p>Version {{ $version }}</p>
    <p>Add features under <code>modules/MediRx/</code> (Controllers, Services, Models, etc.).</p>
</body>
</html>
