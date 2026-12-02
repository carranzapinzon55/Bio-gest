@extends('layouts.app')

@section('title', 'Mis Direcciones | Tenebrios Gold')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/mi_cuenta_style.css') }}?v={{ file_exists(public_path('assets/css/mi_cuenta_style.css')) ? filemtime(public_path('assets/css/mi_cuenta_style.css')) : time() }}">
@endpush

@section('content')
<div class="client-page-shell">
    <div class="client-page-header">
        <h1 class="client-page-title"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Mis Direcciones</h1>
        <a href="{{ route('cliente.cuenta') }}" class="client-back-btn">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a mi cuenta
        </a>
    </div>

    @if($errors->any())
        <div class="client-alert-error" role="alert">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="direcciones-grid">
        <!-- Direcciones Guardadas -->
        <div class="direcciones-list">
            @forelse($direcciones as $dir)
                <article class="dir-card {{ $dir->es_principal ? 'dir-card--principal' : '' }}">
                    <div class="dir-card__header">
                        <h4 class="dir-card__title">{{ $dir->nombre_ubicacion }}</h4>
                        @if($dir->es_principal)
                            <span class="dir-card__badge">Principal</span>
                        @endif
                    </div>
                    <p class="dir-card__address">{{ $dir->direccion }}</p>
                    <div class="dir-card__city">{{ $dir->ciudad }}, {{ $dir->departamento }}</div>

                    <form action="{{ route('cliente.direcciones.destroy', $dir->id_direccion) }}" method="POST" class="dir-delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dir-delete-btn">
                            <i class="fas fa-trash-alt" aria-hidden="true"></i> Eliminar
                        </button>
                    </form>
                </article>
            @empty
                <p class="dir-empty">No tienes direcciones registradas.</p>
            @endforelse
        </div>

        <!-- Formulario Agregar Dirección -->
        <div class="dir-form-card">
            <h3 class="dir-form-card__title">Agregar Dirección</h3>

            <form action="{{ route('cliente.direcciones.store') }}" method="POST" id="formAgregarDireccion">
                @csrf
                <div class="dir-field">
                    <label for="input_nombre_ubicacion" class="dir-label">Nombre Ubicación (Ej: Casa, Finca, Trabajo) *</label>
                    <input type="text" id="input_nombre_ubicacion" name="nombre_ubicacion" data-only-letters="true" minlength="2" maxlength="100" pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'-]+$" title="Solo letras (Ej: Casa, Finca, Oficina)" value="{{ old('nombre_ubicacion', 'Casa') }}" required class="dir-input">
                </div>

                <div class="dir-field">
                    <label for="input_direccion" class="dir-label">Dirección Completa *</label>
                    <input type="text" name="direccion" id="input_direccion" minlength="8" maxlength="255" value="{{ old('direccion') }}" placeholder="Ej: Calle 26 # 68-90, Cra 15 # 45-12, Vereda El Rosal Km 5" required class="dir-input">
                    <small id="direccion_hint" class="dir-hint">Incluye vía colombiana (Calle/Cll, Carrera/Cra, Avenida/Av, Transversal/Tv, Diagonal/Dg, Manzana/Mz, Vereda o Finca) y numeración.</small>
                    <small id="direccion_error_msg" class="dir-error-msg"></small>
                </div>

                <div class="direcciones-row-doble">
                    <div class="dir-field">
                        <label for="select_departamento" class="dir-label">Departamento *</label>
                        <select name="departamento" id="select_departamento" required class="dir-select"></select>
                    </div>
                    <div class="dir-field">
                        <label for="select_ciudad" class="dir-label">Ciudad / Municipio *</label>
                        <select name="ciudad" id="select_ciudad" required class="dir-select"></select>
                    </div>
                </div>

                <button type="submit" class="dir-submit-btn">
                    Guardar Dirección
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const colombiaData = {
        "Bogotá D.C.": ["Bogotá"],
        "Amazonas": ["Leticia", "Puerto Nariño"],
        "Antioquia": ["Medellín", "Bello", "Itagüí", "Envigado", "Apartadó", "Rionegro", "Turbo", "Caucasia", "Sabaneta", "La Estrella", "Caldas", "Copacabana"],
        "Arauca": ["Arauca", "Tame", "Saravena", "Arauquita", "Fortul"],
        "Atlántico": ["Barranquilla", "Soledad", "Malambo", "Sabanalarga", "Puerto Colombia", "Baranoa", "Galapa"],
        "Bolívar": ["Cartagena de Indias", "Magangué", "Turbaco", "El Carmen de Bolívar", "Arjona", "Mompós"],
        "Boyacá": ["Tunja", "Duitama", "Sogamoso", "Chiquinquirá", "Paipa", "Puerto Boyacá", "Villa de Leyva"],
        "Caldas": ["Manizales", "La Dorada", "Chinchiná", "Villamaría", "Riosucio", "Anserma"],
        "Caquetá": ["Florencia", "San Vicente del Caguán", "Puerto Rico", "El Doncello"],
        "Casanare": ["Yopal", "Aguazul", "Villanueva", "Paz de Ariporo", "Monterrey"],
        "Cauca": ["Popayán", "Santander de Quilichao", "Puerto Tejada", "Patía", "Piendamó"],
        "Cesar": ["Valledupar", "Aguachica", "Agustín Codazzi", "Bosconia", "La Jagua de Ibirico"],
        "Chocó": ["Quibdó", "Istmina", "Tadó", "Condoto", "Bahía Solano"],
        "Córdoba": ["Montería", "Cereté", "Sahagún", "Lorica", "Montelíbano", "Planeta Rica", "Tierralta"],
        "Cundinamarca": ["Soacha", "Chía", "Zipaquirá", "Facatativá", "Fusagasugá", "Mosquera", "Madrid", "Funza", "Cajicá", "Girardot", "Cota", "Sopó", "Tocancipá", "La Mesa", "Villeta"],
        "Guainía": ["Inírida"],
        "Guaviare": ["San José del Guaviare", "El Retorno", "Calamar"],
        "Huila": ["Neiva", "Pitalito", "Garzón", "La Plata", "Campoalegre", "Palermo"],
        "La Guajira": ["Riohacha", "Maicao", "Uribia", "San Juan del Cesar", "Fonseca"],
        "Magdalena": ["Santa Marta", "Ciénaga", "Fundación", "El Banco", "Plato", "Zona Bananera"],
        "Meta": ["Villavicencio", "Acacías", "Granada", "Puerto López", "Puerto Gaitán", "Restrepo"],
        "Nariño": ["Pasto", "Tumaco", "Ipiales", "Túquerres", "La Unión"],
        "Norte de Santander": ["Cúcuta", "Ocaña", "Pamplona", "Villa del Rosario", "Los Patios"],
        "Putumayo": ["Mocoa", "Puerto Asís", "Orito", "Valle del Guamuez"],
        "Quindío": ["Armenia", "Calarcá", "Montenegro", "La Tebaida", "Quimbaya", "Circasia"],
        "Risaralda": ["Pereira", "Dosquebradas", "Santa Rosa de Cabal", "La Virginia"],
        "San Andrés y Providencia": ["San Andrés", "Providencia"],
        "Santander": ["Bucaramanga", "Floridablanca", "Girón", "Piedecuesta", "Barrancabermeja", "San Gil", "Socorro", "Barbosa"],
        "Sucre": ["Sincelejo", "Corozal", "San Marcos", "Tolú", "Sampués"],
        "Tolima": ["Ibagué", "Espinal", "Melgar", "Mariquita", "Honda", "Líbano", "Chaparral"],
        "Valle del Cauca": ["Cali", "Palmira", "Buenaventura", "Tuluá", "Cartago", "Buga", "Jamundí", "Yumbo", "Candelaria"],
        "Vaupés": ["Mitú"],
        "Vichada": ["Puerto Carreño", "La Primavera", "Cumaribo"]
    };

    const selectDepto = document.getElementById('select_departamento');
    const selectCiudad = document.getElementById('select_ciudad');
    const oldDepto = @json(old('departamento', 'Bogotá D.C.'));
    const oldCiudad = @json(old('ciudad', 'Bogotá'));

    function cargarDepartamentos() {
        if (!selectDepto) return;
        selectDepto.innerHTML = '';
        Object.keys(colombiaData).forEach(depto => {
            const opt = document.createElement('option');
            opt.value = depto;
            opt.textContent = depto;
            if (depto === oldDepto) opt.selected = true;
            selectDepto.appendChild(opt);
        });
        cargarCiudades(selectDepto.value, oldCiudad);
    }

    function cargarCiudades(depto, ciudadPreferida) {
        if (!selectCiudad) return;
        const ciudades = colombiaData[depto] || [];
        selectCiudad.innerHTML = '';
        ciudades.forEach(ciudad => {
            const opt = document.createElement('option');
            opt.value = ciudad;
            opt.textContent = ciudad;
            if (ciudadPreferida && ciudad === ciudadPreferida) opt.selected = true;
            selectCiudad.appendChild(opt);
        });
    }

    if (selectDepto) {
        cargarDepartamentos();
        selectDepto.addEventListener('change', function () {
            cargarCiudades(this.value, null);
        });
    }

    // Validación estricta de nomenclatura vial colombiana en frontend
    const form = document.getElementById('formAgregarDireccion');
    const inputDir = document.getElementById('input_direccion');
    const errorMsg = document.getElementById('direccion_error_msg');
    const regexDireccion = /^(?=.*\b(?:calle|cll|cl|carrera|cra|cr|kr|avenida|av|ac|ak|transversal|tv|trv|diagonal|dg|diag|manzana|mz|vereda|vda|finca|kil[oó]metro|km|autopista|circular)\b)(?=.*\d)(?!.*([a-zA-ZáéíóúüñÁÉÍÓÚÜÑ])\1{3,})[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9\s#°º.,\-\/]+$/i;

    function validarDireccionFrontend() {
        if (!inputDir) return true;
        const val = inputDir.value.trim();
        let mensaje = '';

        if (val.length < 8) {
            mensaje = 'La dirección debe tener al menos 8 caracteres.';
        } else if (!regexDireccion.test(val)) {
            mensaje = 'Ingresa una nomenclatura vial válida en Colombia (ej. Calle, Carrera, Avenida, Transversal, Diagonal, Manzana, Vereda o Finca con su numeración).';
        }

        inputDir.setCustomValidity(mensaje);
        if (errorMsg) {
            if (mensaje) {
                errorMsg.textContent = mensaje;
                errorMsg.style.display = 'block';
                inputDir.style.borderColor = '#dc2626';
            } else {
                errorMsg.style.display = 'none';
                inputDir.style.borderColor = '#ccc';
            }
        }
        return mensaje === '';
    }

    if (inputDir) {
        inputDir.addEventListener('input', validarDireccionFrontend);
    }
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!validarDireccionFrontend()) {
                e.preventDefault();
                inputDir.reportValidity();
            }
        });
    }
});
</script>
@endpush
