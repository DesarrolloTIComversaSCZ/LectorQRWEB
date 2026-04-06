@extends('template.template')

@section('content')
    <br>
    <a href="{{ route('homologation.index') }}" class="ui-button  ui-btn-primary">Volver</a>
    <div class="card mt-5 pb-7">
        <div class="header pt-3 pl-4 pb-1">

            {{ isset($product) && isset($product->id) ? 'Editar Homologación' : 'Nueva Homologación' }}
        </div>
        <div class="body p-4">
            <div class="flex-justify-center">
                <form class="row align-center" style="max-width:500px !important;" method="POST" id="form">
                    @csrf

                    <!-- ID oculto -->
                    @if (isset($product) && isset($product->id))
                        <input type="hidden" name="id" id="id" value="{{ $product->id }}">
                    @endif

                    <!-- SKU SAP -->
                    <div class="input-container col-12 col-md-12">
                        <label for="sap_sku">SKU SAP:</label>
                        <input type="text" id="sap_sku" name="sap_sku" oninput="evalInput(this)"
                            class="minLenght-0 maxLenght-50" placeholder="Ingrese el SKU de SAP" autocomplete="off"
                            value="{{ old('sap_sku', $product->sap_sku ?? '') }}">
                        <span class="error-message">
                            @error('sap_sku')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <!-- NIT Proveedor -->
                    <div class="input-container col-12 col-md-12">
                        <label for="provider_nit">NIT Proveedor:</label>
                        <input type="text" id="provider_nit" name="provider_nit" oninput="evalInput(this)"
                            class="minLenght-0 maxLenght-20" placeholder="Ingrese el NIT del proveedor" autocomplete="off"
                            value="{{ old('provider_nit', $product->provider_nit ?? '') }}">
                        <span class="error-message">
                            @error('provider_nit')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <!-- Nombre Proveedor -->
                    <div class="input-container col-12 col-md-12">
                        <label for="provider_name">Nombre del Proveedor:</label>
                        <input type="text" id="provider_name" name="provider_name" oninput="evalInput(this)"
                            placeholder="Ingrese el nombre del proveedor" autocomplete="off"
                            value="{{ old('provider_name', $product->provider_name ?? '') }}">
                        <span class="error-message">
                            @error('provider_name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <!-- SKU Proveedor -->
                    <div class="input-container col-12 col-md-12">
                        <label for="provider_sku">SKU Proveedor:</label>
                        <input type="text" id="provider_sku" name="provider_sku" oninput="evalInput(this)"
                            class="minLenght-0 maxLenght-50" placeholder="Ingrese el SKU del proveedor" autocomplete="off"
                            value="{{ old('provider_sku', $product->provider_sku ?? '') }}">
                        <span class="error-message">
                            @error('provider_sku')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <!-- Descripción Proveedor -->
                    <div class="input-container col-12 col-md-12">
                        <label for="provider_description">Descripción Proveedor:</label>
                        <input type="text" id="provider_description" name="provider_description"
                            oninput="evalInput(this)" class="minLenght-0 maxLenght-100"
                            placeholder="Ingrese la descripción del proveedor" autocomplete="off"
                            value="{{ old('provider_description', $product->provider_description ?? '') }}">
                        <span class="error-message">
                            @error('provider_description')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <br>
                    <!-- Botón de envío -->
                    <div class="input-container col-12">
                        <input type="button" class="ui-button ui-btn-primary" value="Guardar" onclick="submitForm()">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        async function submitForm() {
            let form = document.getElementById("form");
            let formData = new FormData(form);
            let id = document.getElementById("id") ? document.getElementById("id").value : null;

            let url = id ?
                "{{ route('homologation.update') }}" :
                "{{ route('homologation.store') }}";

            let method = id ? "PUT" : "POST";

            if (id) {
                formData.append("_method", "PUT");
            }
            try {
                let response = await fetch(url, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                });

                let data = await response.json();
                if (data.status == 1) {
                    Swal.fire({
                        title: "Genial!",
                        text: data.message,
                        icon: "success",
                    }).then(() => {
                        id == null ?
                            window.location.reload() : window.location.href = "/homologaciones";
                    });
                } else {
                    Swal.fire({
                        title: "UPS!",
                        text: data.message,
                        icon: "error",
                    }).then(() => {
                        id == null ?
                            window.location.reload() : window.location.href = "/homologaciones";
                    });
                }

            } catch (error) {
                id == null ?
                    window.location.reload() : window.location.href = "/homologaciones";
            }
        }
    </script>
@endsection
