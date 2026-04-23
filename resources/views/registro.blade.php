<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro Biométrico | Pro</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        dark: '#0B0F19',
                        glass: 'rgba(30, 41, 59, 0.7)',
                        primary: '#0ea5e9', // Sky 500
                        accent: '#06b6d4',  // Cyan 500
                    }
                }
            }
        }
    </script>

    <style>
        /* Ocultar flechas del input number */
        input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        #canvas_captura { display: none; }
        
        /* Animación de escaneo para la cámara */
        .scan-line {
            position: absolute; width: 100%; height: 2px; background: rgba(6, 182, 212, 0.7);
            box-shadow: 0 0 10px rgba(6, 182, 212, 1); top: 0; left: 0;
            animation: scan 3s infinite linear; z-index: 20; display: none;
        }
        @keyframes scan { 0% { top: 0; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { top: 100%; opacity: 0; } }
        .scanning .scan-line { display: block; }
    </style>
</head>
<body class="bg-dark text-slate-300 min-h-screen flex items-center justify-center p-4 relative overflow-hidden font-sans">

    <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-primary/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-accent/20 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-6xl bg-glass backdrop-blur-2xl border border-slate-700/50 rounded-3xl shadow-[0_0_50px_rgba(0,0,0,0.5)] flex flex-col lg:flex-row overflow-hidden">
        
        <div class="w-full lg:w-7/12 p-8 md:p-12">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-white mb-2 tracking-tight">Crear Identidad <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">Digital</span></h2>
                <p class="text-slate-400 text-sm">Ingrese sus datos personales para la nueva credencial.</p>
            </div>
            
            <form id="registroForm" class="space-y-5">
                
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nombres completos</label>
                    <input type="text" id="nombre" placeholder="Ej. Joel Rene" required
                           class="w-full p-3.5 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Apellido Paterno</label>
                        <input type="text" id="apellido_paterno" placeholder="Paterno" required
                               class="w-full p-3.5 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Apellido Materno</label>
                        <input type="text" id="apellido_materno" placeholder="Materno (Opcional)"
                               class="w-full p-3.5 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Correo Electrónico</label>
                        <input type="email" id="email" placeholder="correo@empresa.com" required
                               class="w-full p-3.5 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Celular</label>
                        <input type="number" id="celular" placeholder="8 dígitos numéricos" required
                               class="w-full p-3.5 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Contraseña de seguridad</label>
                        <div class="relative">
                            <input type="password" id="password" placeholder="Min 8. Mayúscula y Número" required
                                   class="w-full p-3.5 pr-12 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-all">
                            <button type="button" onclick="togglePassword('password', 'icono_ojo_1')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-accent transition-colors">
                                <svg id="icono_ojo_1" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Confirmación</label>
                        <div class="relative">
                            <input type="password" id="password_conf" placeholder="Repetir contraseña" required
                                   class="w-full p-3.5 pr-12 bg-slate-900/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-all">
                            <button type="button" onclick="togglePassword('password_conf', 'icono_ojo_2')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-accent transition-colors">
                                <svg id="icono_ojo_2" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <div id="error_pass" class="text-red-400 text-xs mt-1 hidden font-medium">Las contraseñas no coinciden</div>
                    </div>
                </div>
                
                <input type="hidden" id="foto_base64_input">
                
                <div class="pt-4">
                    <button type="submit" id="btn_enviar" class="w-full bg-gradient-to-r from-primary to-accent hover:from-sky-400 hover:to-cyan-400 text-white p-4 rounded-xl font-bold text-lg shadow-[0_0_20px_rgba(6,182,212,0.3)] transition-all transform hover:-translate-y-1">
                        Registrar Identidad
                    </button>
                    <p id="mensaje_final" class="text-center font-semibold mt-4 text-sm h-5"></p>
                </div>
                
                <div class="text-center pt-2">
                    <a href="/login" class="text-slate-500 hover:text-accent transition duration-300 text-sm font-medium">¿Ya tienes credencial? Iniciar sesión</a>
                </div>
            </form>
        </div>

        <div class="w-full lg:w-5/12 bg-slate-900/60 p-8 md:p-12 flex flex-col justify-center items-center border-t lg:border-t-0 lg:border-l border-slate-700/50 relative">
            
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-accent/20 text-accent mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8v4.18C3 15.6 6.58 19 12 19c5.42 0 9-3.4 9-6.82V8m-9 4h.01M12 8v4.01M15.53 5.47a9.014 9.014 0 00-7.06 0M8 5a4.002 4.002 0 018 0"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white">Módulo Biométrico</h3>
                <p id="status_ia" class="text-slate-400 text-sm mt-1 transition-colors duration-300">Inicializando motor neuronal...</p>
            </div>

            <div id="video-wrapper" class="w-full aspect-[4/3] bg-black rounded-2xl overflow-hidden relative shadow-[0_0_30px_rgba(0,0,0,0.8)] border-2 border-slate-700 transition-colors duration-500">
                <div class="scan-line"></div>
                <video id="video" autoplay muted class="absolute w-full h-full object-cover z-0"></video>
                <canvas id="overlay" class="absolute w-full h-full z-10"></canvas>
                
                <div id="caja_previa" class="absolute inset-0 z-30 hidden bg-black">
                    <img id="foto_previa" class="w-full h-full object-cover opacity-80" alt="Vista Previa">
                    <div class="absolute inset-0 ring-4 ring-inset ring-accent rounded-2xl"></div>
                    <div class="absolute bottom-4 left-0 w-full text-center">
                        <span class="bg-black/70 text-accent px-4 py-1 rounded-full text-xs font-bold backdrop-blur-sm border border-accent/30">Mapeo completado</span>
                    </div>
                </div>
            </div>
            
            <button type="button" id="btn_capturar" onclick="capturarFoto()" disabled
                    class="mt-8 w-full bg-slate-800 text-slate-400 border border-slate-700 py-3 px-6 rounded-xl font-bold transition-all duration-300 disabled:opacity-50">
                Esperando rostro...
            </button>
        </div>
    </div>

    <canvas id="canvas_captura" width="640" height="480"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

    <script>
        const video = document.getElementById('video');
        const overlay = document.getElementById('overlay');
        const btnCapturar = document.getElementById('btn_capturar');
        const statusIA = document.getElementById('status_ia');
        const cajaPrevia = document.getElementById('caja_previa');
        const fotoPrevia = document.getElementById('foto_previa');
        const videoWrapper = document.getElementById('video-wrapper');
        const fotoBase64Input = document.getElementById('foto_base64_input');
        
        let rostroDetectado = false;

        async function iniciar() {
            try {
                await Promise.all([
                    faceapi.nets.ssdMobilenetv1.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68Net.loadFromUri('/models')
                ]);
                const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
                video.srcObject = stream;
            } catch (err) {
                statusIA.innerText = "Error: Cámara no detectada.";
                statusIA.className = "text-red-400 text-sm mt-1";
            }
        }

        video.addEventListener('play', () => {
            const displaySize = { width: video.offsetWidth, height: video.offsetHeight };
            faceapi.matchDimensions(overlay, displaySize);

            setInterval(async () => {
                if (!cajaPrevia.classList.contains('hidden')) return;

                const detections = await faceapi.detectAllFaces(video).withFaceLandmarks();
                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                
                const context = overlay.getContext('2d');
                context.clearRect(0, 0, overlay.width, overlay.height);
                
                // Dibujamos el rostro con un color personalizado (Cian)
                faceapi.draw.drawDetections(overlay, resizedDetections, { withScore: false, boxColor: '#06b6d4' });

                if (detections.length > 0) {
                    rostroDetectado = true;
                    videoWrapper.classList.add('scanning', 'border-accent');
                    videoWrapper.classList.remove('border-slate-700');
                    
                    btnCapturar.disabled = false;
                    btnCapturar.innerHTML = '<span class="text-accent">●</span> Capturar Credencial';
                    btnCapturar.className = "mt-8 w-full bg-accent/10 border border-accent text-accent py-3 px-6 rounded-xl font-bold transition-all duration-300 shadow-[0_0_15px_rgba(6,182,212,0.2)] hover:bg-accent hover:text-white";
                    
                    statusIA.innerText = "Sujeto detectado. Listo para captura.";
                    statusIA.className = "text-accent text-sm mt-1 transition-colors duration-300 font-medium";
                } else {
                    rostroDetectado = false;
                    videoWrapper.classList.remove('scanning', 'border-accent');
                    videoWrapper.classList.add('border-slate-700');
                    
                    btnCapturar.disabled = true;
                    btnCapturar.innerHTML = 'Buscando sujeto...';
                    btnCapturar.className = "mt-8 w-full bg-slate-800 text-slate-400 border border-slate-700 py-3 px-6 rounded-xl font-bold transition-all duration-300 opacity-70";
                    
                    statusIA.innerText = "Colóquese frente al escáner.";
                    statusIA.className = "text-slate-400 text-sm mt-1 transition-colors duration-300";
                }
            }, 300);
        });

        function capturarFoto() {
            if (!rostroDetectado) return;

            if (btnCapturar.innerText.includes("Reintentar")) {
                cajaPrevia.classList.add('hidden');
                btnCapturar.innerHTML = 'Buscando sujeto...';
                btnCapturar.className = "mt-8 w-full bg-slate-800 text-slate-400 border border-slate-700 py-3 px-6 rounded-xl font-bold transition-all duration-300";
                statusIA.innerText = "Escáner reiniciado.";
                statusIA.className = "text-slate-400 text-sm mt-1";
                return;
            }

            const canvasCaptura = document.getElementById('canvas_captura');
            const context = canvasCaptura.getContext('2d');
            canvasCaptura.width = video.videoWidth;
            canvasCaptura.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvasCaptura.width, canvasCaptura.height);
            
            const base64Data = canvasCaptura.toDataURL('image/jpeg', 0.8);
            fotoBase64Input.value = base64Data;
            
            fotoPrevia.src = base64Data;
            cajaPrevia.classList.remove('hidden');
            
            btnCapturar.innerHTML = '🔄 Reintentar escaneo';
            btnCapturar.className = "mt-8 w-full bg-slate-700 hover:bg-slate-600 text-white py-3 px-6 rounded-xl font-bold transition-all duration-300";
            
            statusIA.innerText = "Biometría asegurada.";
            statusIA.className = "text-green-400 font-medium text-sm mt-1";
        }

        document.getElementById('registroForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const pass = document.getElementById('password').value;
            const passConf = document.getElementById('password_conf').value;
            const errorPass = document.getElementById('error_pass');
            const celular = document.getElementById('celular').value;
            const mensajeFinal = document.getElementById('mensaje_final');

            if (pass !== passConf) {
                errorPass.classList.remove('hidden'); return;
            } else { errorPass.classList.add('hidden'); }

            if (celular.length !== 8) {
                mensajeFinal.innerText = "Error: El celular debe tener 8 dígitos.";
                mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-red-400"; return;
            }

            if (!fotoBase64Input.value) {
                mensajeFinal.innerText = "Error: Requiere mapeo facial.";
                mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-red-400"; return;
            }

            mensajeFinal.innerText = "Cifrando y transmitiendo datos...";
            mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-accent animate-pulse";

            const formData = {
                nombre: document.getElementById('nombre').value,
                apellido_paterno: document.getElementById('apellido_paterno').value,
                apellido_materno: document.getElementById('apellido_materno').value,
                email: document.getElementById('email').value,
                celular: celular,
                password: pass,
                foto_base64: fotoBase64Input.value
            };

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch('/api/registro', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (response.ok) {
                    mensajeFinal.innerText = "Identidad registrada. Redirigiendo a nodo de acceso...";
                    mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-green-400";
                    
                    setTimeout(() => {
                        if(video.srcObject) {
                            video.srcObject.getTracks().forEach(track => track.stop());
                        }
                        window.location.href = "/login";
                    }, 2500);
                    
                } else {
                    let mensajeError = "Anomalía detectada: ";
                    if(data.errors) { mensajeError += Object.values(data.errors)[0][0]; } 
                    else if (data.message) { mensajeError += data.message; }
                    mensajeFinal.innerText = mensajeError;
                    mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-red-400";
                }
            } catch (error) {
                mensajeFinal.innerText = "Fallo crítico en el enlace del servidor.";
                mensajeFinal.className = "text-center font-semibold mt-4 text-sm text-red-400";
            }
        });

        // Función para ocultar/mostrar contraseña con ojito
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            } else {
                input.type = "password";
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            }
        }

        iniciar();
    </script>
</body>
</html>