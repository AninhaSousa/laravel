<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html, body {
                background-color: #f3f4f6;
                color: #111827;
                font-family: 'Figtree', sans-serif;
                font-weight: 400;
                height: 100vh;
                margin: 0;
            }

            .min-h-screen {
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }

            .relative {
                position: relative;
            }

            .flex {
                display: flex;
            }

            .flex-col {
                flex-direction: column;
            }

            .items-center {
                align-items: center;
            }

            .justify-center {
                justify-content: center;
            }

            .text-center {
                text-align: center;
            }

            .text-6xl {
                font-size: 3.75rem;
                line-height: 1;
            }

            .text-3xl {
                font-size: 1.875rem;
                line-height: 2.25rem;
            }

            .font-bold {
                font-weight: 700;
            }

            .text-gray-900 {
                color: #111827;
            }

            .text-gray-500 {
                color: #6b7280;
            }

            .text-red-600 {
                color: #dc2626;
            }

            .mt-6 {
                margin-top: 1.5rem;
            }

            .space-y-6 > * + * {
                margin-top: 1.5rem;
            }

            .underline {
                text-decoration: underline;
            }

            a {
                color: #3b82f6;
            }

            a:hover {
                color: #1d4ed8;
            }

            .p-8 {
                padding: 2rem;
            }

            .bg-white {
                background-color: white;
            }

            .rounded-lg {
                border-radius: 0.5rem;
            }

            .shadow-lg {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center">
            <div class="text-center">
                <h1 class="text-6xl font-bold text-gray-900">
                    Laravel
                </h1>

                <p class="text-3xl text-gray-500 mt-6">
                    Bem-vindo ao Laravel rodando em Docker!
                </p>

                <div class="mt-6">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <p class="text-gray-500">
                            ✅ Aplicação funcionando na porta <span class="font-bold text-red-600">3000</span>
                        </p>
                        <p class="text-gray-500 mt-6">
                            Seu Laravel está pronto para desenvolvimento!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
