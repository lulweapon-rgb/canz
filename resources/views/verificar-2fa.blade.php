<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paso 2: Verificación | Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: { dark: '#0B0F19', glass: 'rgba(30, 41, 59, 0.7)', primary: '#0ea5e9', accent: '#06b6d4' }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-slate-300 min-h-screen flex items-center justify-center p-4 relative overflow-hidden font-sans">

    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-glass backdrop-blur-2xl border border-slate-700/50 rounded-3xl shadow-[0_0_50px_rgba(0,0,0,0.5)] p-8 md:p-10 text-center">
        
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-800 border border-slate-600 text-accent mb-6 shadow-[0_0_20px_rgba(6,182,212,0.2)]">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>

        <h2 class="text-2xl font-bold text-white mb-2">Código de Seguridad</h2>
        <p class="text-slate-400 text-sm mb-8">Hemos enviado un código de 6 dígitos a su terminal (correo electrónico).</p>
        
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm font-semibold animate-pulse">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/verificar-2fa" method="POST" class="space-y-6">
            @csrf
            <div>
                <input type="text" name="codigo" maxlength="6" placeholder="000000" required autocomplete="off"
                       class="w-full bg-slate-900/80 border-2 border-slate-600 rounded-xl py-4 text-center text-3xl font-mono tracking-[0.5em] text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all shadow-inner">
            </div>
            
            <button type="submit" class="w-full bg-gradient-to-r from-primary to-accent hover:from-sky-400 hover:to-cyan-400 text-white py-4 rounded-xl font-bold text-lg shadow-[0_0_20px_rgba(6,182,212,0.3)] transition-all transform hover:-translate-y-1">
                Verificar y Acceder
            </button>
        </form>
    </div>

</body>
</html>