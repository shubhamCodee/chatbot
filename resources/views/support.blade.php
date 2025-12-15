<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enjay Support</title>
    <style>
        /* 1. Reset Body - This fixes the centering issue */
        body { 
            margin: 0; 
            font-family: sans-serif;
            background-color: #f3f4f6;
            /* NO display: flex here! */
        }

        /* 2. Navbar Styling */
        nav {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 4px solid #E11D48; /* Red Line to prove it worked */
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logo { font-weight: bold; font-size: 20px; color: #333; }

        /* 3. Content Styling */
        .content {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">Enjay IT Solutions</div>
    </nav>

    <div class="content">
        <h1>Documentation & Support</h1>
        <p style="color: #666;">Welcome. The chat widget is ready in the bottom right.</p>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
    <script type="module">
        import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

        createChat({
            webhookUrl: 'https://unm1etdwhlfjmkb3naqt5ofc.hooks.n8n.cloud/webhook/703c3fec-0958-4fb4-b916-86887ac9f321/chat',
            target: 'body',
            mode: 'window', 
            showWelcomeScreen: true,
            style: {
                default: {
                    primaryColor: '#E11D48',
                },
            },
        });
    </script>
</body>
</html>