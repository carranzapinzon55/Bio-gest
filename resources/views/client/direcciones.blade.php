@extends('layouts.app')

@section('title', 'Mis Direcciones | Tenebrios Gold')

@section('content')
<div style="max-width:900px; margin:40px auto; padding:0 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h1 style="color:#151515; margin:0;"><i class="fas fa-map-marker-alt" style="color:#e4b353;"></i> Mis Direcciones</h1>
        <a href="{{ route('cliente.cuenta') }}" style="color:#151515; text-decoration:none; font-weight:600;">Volver a mi cuenta</a>
    </div>

    @if($errors->any())
        <div style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:30px;">
        <!-- Direcciones Guardadas -->
        <div>
            @forelse($direcciones as $dir)
                <div style="background:#fff; border-radius:8px; padding:20px; box-shadow:0 3px 10px rgba(0,0,0,0.06); margin-bottom:15px; border-left:4px solid {{ $dir->es_principal ? '#e4b353' : '#ccc' }};">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <h4 style="margin:0; color:#151515;">{{ $dir->nombre_ubicacion }}</h4>
                        @if($dir->es_principal)
                            <span style="font-size:0.75rem; background:#fef3c7; color:#92400e; padding:2px 8px; border-radius:10px; font-weight:700;">Principal</span>
                        @endif
                    </div>
                    <p style="color:#555; margin:8px 0;">{{ $dir->direccion }}</p>
                    <div style="color:#888; font-size:0.85rem;">{{ $dir->ciudad }}, {{ $dir->departamento }}</div>
                    
                    <form action="{{ route('cliente.direcciones.destroy', $dir->id_direccion) }}" method="POST" style="margin-top:12px; text-align:right;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:0.85rem; font-weight:600;">
                            <i class="fas fa-trash-alt"></i> Eliminar
                        </button>
                    </form>
                </div>
            @empty
                <p style="color:#777;">No tienes direcciones registradas.</p>
            @endforelse
        </div>

        <!-- Formulario Agregar Dirección -->
        <div style="background:#fff; border-radius:8px; padding:25px; box-shadow:0 3px 10px rgba(0,0,0,0.06);">
            <h3 style="color:#151515; margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">Agregar Dirección</h3>
            
            <form action="{{ route('cliente.direcciones.store') }}" method="POST" id="formAgregarDireccion">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="display:block; font-weight:700; margin-bottom:4px; font-size:0.9rem; color:#333;">Nombre Ubicación (Ej: Casa, Finca, Trabajo) *</label>
                    <input type="text" name="nombre_ubicacion" data-only-letters="true" minlength="2" maxlength="100" pattern="^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'-]+$" title="Solo letras (Ej: Casa, Finca, Oficina)" value="{{ old('nombre_ubicacion', 'Casa') }}" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>

                <div style="margin-bottom:12px;">
                    <label for="input_direccion" style="display:block; font-weight:700; margin-bottom:4px; font-size:0.9rem; color:#333;">Dirección Completa *</label>
                    <input type="text" name="direccion" id="input_direccion" minlength="8" maxlength="255" value="{{ old('direccion') }}" placeholder="Ej: Calle 26 # 68-90, Cra 15 # 45-12, Vereda El Rosal Km 5" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    <small id="direccion_hint" style="display:block; color:#64748b; font-size:0.75rem; margin-top:4px;">Incluye vía colombiana (Calle/Cll, Carrera/Cra, Avenida/Av, Transversal/Tv, Diagonal/Dg, Manzana/Mz, Vereda o Finca) y numeración.</small>
                    <small id="direccion_error_msg" style="display:none; color:#dc2626; font-size:0.78rem; font-weight:600; margin-top:4px;"></small>
                </div>

                <div style="display:flex; gap:10px; margin-bottom:16px;">
                    <div style="flex:1;">
                        <label for="select_departamento" style="display:block; font-weight:700; margin-bottom:4px; font-size:0.9rem; color:#333;">Departamento *</label>
                        <select name="departamento" id="select_departamento" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                        </select>
                    </div>
                    <div style="flex:1;">
                        <label for="select_ciudad" style="display:block; font-weight:700; margin-bottom:4px; font-size:0.9rem; color:#333;">Ciudad / Municipio *</label>
                        <select name="ciudad" id="select_ciudad" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; background:#fff;">
                        </select>
                    </div>
                </div>

                <button type="submit" style="width:100%; background:#151515; color:#e4b353; border:none; padding:10px; border-radius:6px; font-weight:700; cursor:pointer;">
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
