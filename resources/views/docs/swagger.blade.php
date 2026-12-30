<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swagger UI - Poliklinik App</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        body {
            margin: 0;
            background: #f8fafc;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .topbar-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 24px;
            background: #0f172a;
            color: #ffffff;
            border-bottom: 1px solid #1e293b;
        }
        .topbar-custom a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 12px;
            border: 1px solid #334155;
            border-radius: 6px;
        }
        .topbar-custom a:hover {
            background: #1e293b;
            color: #ffffff;
        }
        .topbar-title {
            font-size: 16px;
            font-weight: 600;
        }
        .swagger-ui .topbar {
            display: none;
        }
    </style>
</head>
<body>
    <div class="topbar-custom">
        <div class="topbar-title">Poliklinik App &mdash; Swagger / OpenAPI Docs</div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ $specUrl }}" target="_blank" rel="noopener">OpenAPI JSON</a>
            <a href="{{ url('/') }}">Kembali ke Aplikasi</a>
        </div>
    </div>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script>
        window.onload = () => {
            window.ui = SwaggerUIBundle({
                url: @json($specUrl),
                dom_id: '#swagger-ui',
                deepLinking: true,
                docExpansion: 'list',
                filter: true,
                persistAuthorization: true,
                tryItOutEnabled: true,
            });
        };
    </script>
</body>
</html>
