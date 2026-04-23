<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acceso Biométrico | Pro</title>
    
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
    <style>
        .scan-line {
            position: absolute; width: 100%; height: 2px; background: rgba(6, 182, 212, 0.7);
            box-shadow: 0 0 15px rgba(6, 182, 212, 1); top: 0; left: 0;
            animation: scan 2.5s infinite linear; z-index: 20;
        }
        @keyframes scan { 0% { top: 0; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { top: 100%; opacity: 0; } }
    </style>
</head>
<body class="bg-dark text-slate-300 min-h-screen flex items-center justify-center p-4 relative overflow-hidden font-sans">

    <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-primary/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-accent/20 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-5xl bg-glass backdrop-blur-2xl border border-slate-700/50 rounded-3xl shadow-[0_0_50px_rgba(0,0,0,0.5)] flex flex-col lg:flex-row overflow-hidden">
        
        <div class="w-full lg:w-1/2 p-8 md:p-12 flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-slate-700/50">
            <h2 class="text-4xl font-bold text-white mb-4 tracking-tight">Acceso <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">Seguro</span></h2>
            <p class="text-slate-400 mb-8">Autenticación biométrica de cero clics. Por favor, mire directamente al escáner.</p>
            
            <div class="bg-slate-900/60 p-6 rounded-2xl border border-slate-700 mb-8">
                <div class="flex items-center gap-4 mb-2">
                    <div id="status_indicator" class="w-3 h-3 rounded-full bg-yellow-400 animate-pulse shadow-[0_0_10px_rgba(250,204,21,0.5)]"></div>
                    <span class="text-sm font-semibold text-slate-300 uppercase tracking-wider">Estado del Sistema</span>
                </div>
                <p id="status_ia" class="text-lg font-bold text-yellow-400">Inicializando motor de IA...</p>
            </div>

            <div class="mt-auto pt-6 border-t border-slate-700/50">
                <p class="text-sm text-slate-500 mb-4">¿Personal nuevo o credencial no reconocida?</p>
                <a href="/registro" class="block text-center w-full bg-slate-800 hover:bg-slate-700 text-white p-4 rounded-xl font-bold transition-all border border-slate-600 hover:border-slate-500 shadow-lg">
                    Registrar Nueva Identidad
                </a>
            </div>
        </div>

        <div class="w-full lg:w-1/2 bg-slate-900/40 p-8 md:p-12 flex items-center justify-center relative">
            <div id="video-wrapper" class="w-full aspect-square md:aspect-[4/3] bg-black rounded-2xl overflow-hidden relative shadow-[0_0_40px_rgba(0,0,0,0.6)] border-2 border-slate-700 transition-colors duration-500">
                <div class="scan-line"></div>
                <video id="video" autoplay muted class="absolute w-full h-full object-cover z-0"></video>
                <canvas id="overlay" class="absolute w-full h-full z-10"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('overlay');
        const statusIA = document.getElementById('status_ia');
        const statusIndicator = document.getElementById('status_indicator');
        const videoWrapper = document.getElementById('video-wrapper');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        let faceMatcher = null; 
        let loginIntentado = false; 

        async function startApp() {
            try {
                await Promise.all([
                    faceapi.nets.ssdMobilenetv1.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                    faceapi.nets.faceRecognitionNet.loadFromUri('/models')
                ]);
                
                statusIA.innerText = "Sincronizando base de datos...";
                faceMatcher = await cargarUsuariosYCrearMatcher();
                
                if(!faceMatcher) {
                    actualizarEstado("Error: No hay credenciales válidas registradas.", "red");
                    return; 
                }

                actualizarEstado("Sistema en línea. Escaneando...", "accent");
                intentarPrenderCamara(0);

            } catch (error) {
                console.error("Fallo Crítico al iniciar la IA:", error);
                actualizarEstado("Error al inicializar la IA. Revisa consola.", "red");
            }
        }

        function intentarPrenderCamara(intento) {
            navigator.mediaDevices.getUserMedia({ video: {} })
                .then(stream => {
                    video.srcObject = stream;
                })
                .catch(err => {
                    console.error("Error al acceder a cámara:", err);
                    if ((err.name === 'NotReadableError' || err.name === 'TrackStartError') && intento < 3) {
                        statusIA.innerText = "Cámara ocupada. Reintentando...";
                        setTimeout(() => intentarPrenderCamara(intento + 1), 1000); 
                    } else {
                        actualizarEstado("Error: No se pudo acceder a la cámara.", "red");
                    }
                });
        }

        async function cargarUsuariosYCrearMatcher() {
            const response = await fetch('/api/obtener-todos-los-usuarios');
            const usuarios = await response.json();
            if (usuarios.length === 0) return null;

            const labeledDescriptors = await Promise.all(
                usuarios.map(async (user) => {
                    if(!user.foto_base64) return null;
                    try {
                        const img = new Image();
                        img.src = user.foto_base64;
                        await img.decode(); // Si la foto es falsa (como la de Postman), aquí salta al catch
                        const detection = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
                        if (detection) return new faceapi.LabeledFaceDescriptors(user.email, [detection.descriptor]);
                    } catch (e) {
                        console.warn(`Imagen corrupta para el usuario ${user.email}, saltando a la siguiente...`);
                    }
                    return null;
                })
            );
            const validDescriptors = labeledDescriptors.filter(d => d !== null);
            if (validDescriptors.length === 0) return null;
            return new faceapi.FaceMatcher(validDescriptors, 0.4); 
        }

        function actualizarEstado(mensaje, colorClass) {
            statusIA.innerText = mensaje;
            statusIA.className = `text-lg font-bold text-${colorClass}-400`;
            statusIndicator.className = `w-3 h-3 rounded-full bg-${colorClass}-400 animate-pulse shadow-[0_0_10px_rgba(var(--tw-colors-${colorClass}-400),0.5)]`;
            
            if(colorClass === 'green') {
                videoWrapper.classList.replace('border-slate-700', 'border-green-400');
            } else if (colorClass === 'red') {
                videoWrapper.classList.replace('border-slate-700', 'border-red-500');
            }
        }

        video.addEventListener('play', () => {
            const displaySize = { width: video.offsetWidth, height: video.offsetHeight };
            faceapi.matchDimensions(canvas, displaySize);

            setInterval(async () => {
                if(loginIntentado) return; 

                const detections = await faceapi.detectAllFaces(video).withFaceLandmarks().withFaceDescriptors();
                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                
                const context = canvas.getContext('2d');
                context.clearRect(0, 0, canvas.width, canvas.height);
                faceapi.draw.drawDetections(canvas, resizedDetections, { boxColor: '#06b6d4' }); 

                if (faceMatcher && detections.length > 0) {
                    const bestMatch = faceMatcher.findBestMatch(detections[0].descriptor);
                    
                    if (bestMatch.label !== 'unknown') {
                        loginIntentado = true; 
                        actualizarEstado(`¡Sujeto identificado! Contactando servidor...`, "green");
                        
                        fetch('/api/login-biometrico', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ email: bestMatch.label }) 
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.redirect) window.location.href = data.redirect;
                        });
                    } else {
                        actualizarEstado("Sujeto desconocido. Acceso denegado.", "red");
                    }
                } else if (!loginIntentado && faceMatcher) {
                    actualizarEstado("Sistema en línea. Escaneando...", "accent");
                    videoWrapper.classList.remove('border-green-400', 'border-red-500');
                    videoWrapper.classList.add('border-slate-700');
                }
            }, 300); 
        });

        startApp();
    </script>
</body>
</html>