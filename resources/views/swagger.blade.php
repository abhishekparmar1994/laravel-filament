<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balaji Enterprise API v1 — Swagger Docs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.18.2/swagger-ui.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }
        .topbar-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 24px;
            background: #14532d;
            color: #ffffff;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }
        .topbar-banner a {
            color: #bbf7d0;
            text-decoration: none;
            font-weight: 600;
        }
        .topbar-banner a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header class="topbar-banner">
        <span>Balaji Enterprise Vegetable Delivery Platform — REST API v1 (OpenAPI 3.0.3)</span>
        <span>
            <a href="{{ url('/swagger.json') }}" target="_blank" rel="noopener">swagger.json</a>
            &nbsp;|&nbsp;
            <a href="{{ url('/admin') }}">Admin Panel</a>
        </span>
    </header>

    <main id="swagger-ui"></main>

    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.18.2/swagger-ui-bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.18.2/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function () {
            window.ui = SwaggerUIBundle({
                url: "{{ url('/swagger.json') }}",
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset,
                ],
                layout: 'StandaloneLayout',
                requestInterceptor: function (request) {
                    request.credentials = 'include';
                    return request;
                },
            });
        };
    </script>
</body>
</html>
