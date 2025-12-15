<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanchay CRM Bot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        // Remapping standard gray to ZINC (Industrial/Metal Gray)
                        gray: {
                            50: '#fafafa',
                            100: '#f4f4f5',
                            200: '#e4e4e7',
                            300: '#d4d4d8',
                            400: '#a1a1aa',
                            500: '#71717a',
                            600: '#52525b',
                            700: '#3f3f46',
                            800: '#27272a',
                            850: '#202023', // Custom deep zinc
                            900: '#18181b',
                            950: '#09090b', // The perfect Zinc black
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-950 text-gray-200 font-sans min-h-screen flex flex-col items-center justify-center p-4 selection:bg-white selection:text-black">

<div class="w-full max-w-3xl bg-gray-950 border border-gray-800 rounded-none md:rounded-lg shadow-none">
    
    <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-gray-950">
        <div class="flex items-center gap-4">
            <div class="h-8 w-8 bg-white text-black flex items-center justify-center font-bold rounded-sm shadow-sm">
                S
            </div>
            <div>
                <h1 class="text-lg font-medium text-white tracking-tight">Sanchay CRM Assistant</h1>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-mono">Online</span>
        </div>
    </div>

    <div class="p-6 space-y-8 min-h-[400px] flex flex-col">
        
        @if(!isset($answer) && !isset($error))
            <div class="flex-1 flex flex-col items-center justify-center text-gray-600 space-y-3 opacity-60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <p class="text-sm font-light">Ask me anything about Sanchay CRM</p>
            </div>
        @endif

        @if(isset($answer))
            <div class="space-y-6">
                <div class="flex justify-end">
                    <div class="bg-gray-900 border border-gray-800 text-gray-200 px-5 py-3 rounded-2xl rounded-tr-sm text-sm inline-block max-w-[85%] shadow-sm">
                        {{ $question }}
                    </div>
                </div>
                
                <div class="flex gap-4 items-start">
                    <div class="shrink-0 mt-1">
                         <div class="h-7 w-7 bg-gray-800 rounded-full flex items-center justify-center text-[10px] text-gray-400 border border-gray-700">AI</div>
                    </div>
                    <div class="bg-transparent text-gray-300 text-sm leading-7 space-y-2 w-full">
                        {{-- Preserving line breaks with pre-wrap --}}
                        <div class="whitespace-pre-wrap font-light">{{ $answer }}</div>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($error))
            <div class="border border-red-900/30 bg-red-900/10 text-red-400 px-4 py-3 rounded-md text-xs font-mono flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $error }}
            </div>
        @endif
    </div>

    <div class="p-4 bg-gray-950 border-t border-gray-800">
        <form action="{{ route('chat.ask') }}" method="POST" class="relative group">
            @csrf
            <div class="relative flex items-center">
                <input 
                    type="text" 
                    name="question" 
                    placeholder="Type your query..." 
                    class="w-full bg-gray-900/50 text-gray-100 border border-gray-800 rounded-lg px-4 py-4 pr-24 focus:outline-none focus:bg-gray-900 focus:border-gray-600 transition-all placeholder-gray-600 font-light text-sm shadow-inner"
                    required 
                    autofocus
                    autocomplete="off"
                >
                <button 
                    type="submit" 
                    class="absolute right-2 top-2 bottom-2 bg-gray-100 hover:bg-white text-black font-medium px-5 rounded-md transition-colors text-xs tracking-wide"
                >
                    SEND
                </button>
            </div>
        </form>
        <div class="mt-3 flex justify-center gap-4">
             <p class="text-[10px] text-gray-700">Sanchay CRM Knowledge Base • Gemini 2.5</p>
        </div>
    </div>
</div>

</body>
</html>