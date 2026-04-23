<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal | Pro</title>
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
<body class="bg-dark text-slate-300 min-h-screen font-sans bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] relative">

    <nav class="bg-glass backdrop-blur-md border-b border-slate-700/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-primary to-accent flex items-center justify-center shadow-[0_0_15px_rgba(6,182,212,0.4)]">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-bold text-xl text-white tracking-wide">Sistema <span class="text-accent">Central</span></span>
                </div>
                
                <div class="flex items-center gap-4 md:gap-6">
                    
                    <div class="flex items-center gap-3 bg-slate-800/60 p-1.5 pr-5 rounded-full border border-slate-600/50 shadow-lg hidden sm:flex transition-all hover:border-accent/50">
                        <div class="relative">
                            <img src="{{ auth()->user()->foto_base64 }}" alt="Foto de perfil" class="w-10 h-10 rounded-full object-cover border-2 border-accent shadow-[0_0_10px_rgba(6,182,212,0.5)]">
                            <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 border-2 border-slate-800 rounded-full"></div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <span class="text-[10px] font-bold text-accent uppercase tracking-widest leading-none mb-1">Verificado</span>
                            <span class="text-sm font-bold text-white leading-none">{{ auth()->user()->nombre }} {{ auth()->user()->apellido }}</span>
                        </div>
                    </div>
                    <a href="/login" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2 rounded-lg text-sm font-semibold transition border border-slate-600 shadow-md hover:shadow-lg">Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="relative rounded-3xl overflow-hidden bg-slate-900/50 border border-slate-700 p-10 md:p-16 shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/10 rounded-full blur-[80px] pointer-events-none"></div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Bienvenido, <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">{{ auth()->user()->nombre }}</span></h1>
            <p class="text-xl text-slate-400 mb-10 max-w-2xl">Su identidad ha sido verificada biométricamente. Todas las conexiones están cifradas y operativas.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-800/50 border border-slate-700/50 p-6 rounded-2xl hover:border-accent/50 transition duration-300 group">
                    <div class="w-12 h-12 bg-slate-700 rounded-xl flex items-center justify-center text-primary mb-4 group-hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Seguridad Activa</h3>
                    <p class="text-sm text-slate-400">Su sesión está protegida por 2FA y reconocimiento facial DCNN.</p>
                </div>
                
                <div class="bg-slate-800/50 border border-slate-700/50 p-6 rounded-2xl hover:border-accent/50 transition duration-300 group">
                    <div class="w-12 h-12 bg-slate-700 rounded-xl flex items-center justify-center text-primary mb-4 group-hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Sistemas Óptimos</h3>
                    <p class="text-sm text-slate-400">Todos los servicios de infraestructura están operando con normalidad.</p>
                </div>
            </div>
        </div>
    </main>

</body>
</html>