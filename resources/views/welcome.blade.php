@extends('layouts.app')

@section('title', 'UNEFA - Gestión de Tesis (Recepción)')

@section('content')
<main class="relative pt-32 pb-20 px-4" x-data="landingForm()">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        
        <!-- Contenido Izquierdo -->
        <div class="text-center lg:text-left space-y-8">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-[#003399] text-xs font-bold tracking-wider uppercase">
                <span class="flex h-2 w-2 rounded-full bg-[#003399] animate-ping"></span>
                Central de Recepción v2.0
            </div>
            
            <h1 class="text-5xl md:text-6xl xl:text-7xl font-extrabold text-slate-900 leading-[1.1] tracking-tight">
                Inicia tu proceso de <br class="hidden md:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#003399] to-[#ffcc00]">Tesis de Grado</span>
            </h1>
            
            <p class="text-lg text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                Nuestra plataforma externa te permite enviar tu solicitud de recepción de forma rápida y segura, conectando directamente con el sistema central de la UNEFA.
            </p>

            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                <div class="flex -space-x-3">
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-200 overflow-hidden"><img src="https://i.pravatar.cc/150?u=1" alt=""></div>
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-200 overflow-hidden"><img src="https://i.pravatar.cc/150?u=2" alt=""></div>
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-200 overflow-hidden"><img src="https://i.pravatar.cc/150?u=3" alt=""></div>
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-slate-900">+500 Estudiantes</p>
                    <p class="text-[0.7rem] text-slate-500 font-medium">Gestionando sus tesis este período</p>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Formulario -->
        <div class="relative group">
            <!-- Efectos de Luces -->
            <div class="absolute -inset-1 bg-gradient-to-r from-[#003399] to-[#ffcc00] rounded-[2rem] blur-xl opacity-20 group-hover:opacity-30 transition-opacity duration-500"></div>
            
            <div class="relative bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[2rem] shadow-2xl border border-slate-100">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Envía tu Solicitud</h3>
                    <p class="text-sm text-slate-500 mt-2 font-medium">Completa los campos para procesar tu registro.</p>
                </div>

                <form @submit.prevent="submitForm" class="space-y-6">
                    @csrf
                    <!-- Campo Nombre -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1" for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" x-model="formData.nombre" required
                            class="w-full px-6 py-4 bg-slate-50/50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-[#003399] transition-all placeholder-slate-400"
                            placeholder="Ej. Juan Pérez">
                    </div>

                    <!-- Campo Correo -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1" for="correo">Correo Institucional</label>
                        <input type="email" id="correo" x-model="formData.correo" required
                            class="w-full px-6 py-4 bg-slate-50/50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-[#003399] transition-all placeholder-slate-400"
                            placeholder="usuario@unefa.edu.ve">
                    </div>

                    <!-- Campo Mensaje -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1" for="mensaje">Tema o Mensaje</label>
                        <textarea id="mensaje" x-model="formData.mensaje" required rows="4"
                            class="w-full px-6 py-4 bg-slate-50/50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-[#003399] transition-all placeholder-slate-400 resize-none"
                            placeholder="Describe brevemente tu tesis o duda..."></textarea>
                    </div>

                    <!-- Botón Submit -->
                    <button type="submit" 
                        :disabled="isSubmitting"
                        class="w-full py-4 px-8 bg-gradient-to-r from-[#003399] to-[#0044cc] text-white font-bold rounded-2xl shadow-xl shadow-blue-900/20 hover:shadow-blue-900/30 hover:-translate-y-0.5 active:scale-[0.98] transition-all flex items-center justify-center gap-3 group/btn">
                        <span x-show="!isSubmitting">Procesar Ahora</span>
                        <span x-show="isSubmitting" style="display: none;" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Conectando con API...
                        </span>
                        <svg x-show="!isSubmitting" class="w-5 h-5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>

                <!-- Mensajes de Respuesta -->
                <div x-show="response.message" 
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-6 p-4 rounded-2xl flex items-center gap-3 border"
                    :class="response.success ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100'">
                    <div class="flex-shrink-0">
                        <template x-if="response.success">
                            <svg class="h-6 w-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </template>
                        <template x-if="!response.success">
                            <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </template>
                    </div>
                    <p class="text-sm font-bold" x-text="response.message"></p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function landingForm() {
        return {
            formData: {
                nombre: '',
                correo: '',
                mensaje: ''
            },
            isSubmitting: false,
            response: {
                success: false,
                message: ''
            },
            async submitForm() {
                this.isSubmitting = true;
                this.response.message = '';
                
                try {
                    const response = await fetch('{{ route("landing.submit") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.formData)
                    });

                    const result = await response.json();
                    this.response.success = result.success;
                    this.response.message = result.message;

                    if (result.success) {
                        this.formData = { nombre: '', correo: '', mensaje: '' };
                    }
                } catch (error) {
                    this.response.success = false;
                    this.response.message = 'Error de conexión. Inténtalo de nuevo.';
                } finally {
                    this.isSubmitting = false;
                }
            }
        }
    }
</script>
@endpush
