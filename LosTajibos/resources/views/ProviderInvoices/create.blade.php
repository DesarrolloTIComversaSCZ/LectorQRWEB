@extends('template.template')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('libs/mutable.ts/src/css/mutable.css') }}">
    <style>
        .container-scan-button {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column
        }

        .container-scan-button .container-img {
            max-width: 200px;
        }

        .container-scan-button .container-img img {
            max-width: 100%;
        }

        .container-camera {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column
        }

        #reader video {
            transform: none;
        }

        @media screen and (min-width: 768px) {
            #reader video {
                transform: scaleX(-1);
            }
        }
    </style>
@endsection
@section('content')
    <div class="card mt-4 pt-5 pb-5" style="padding-left: 15%; padding-right:15%">
        <div class="title center" id="title">
            Escanear Factura Proveedor
        </div>
        <form class="row" id="provider_invoice_form" style="display: none" onsubmit="return false;">
            @csrf
            <!-- Nro Factura -->
            <div class="input-container col-12 col-md-3">
                <label for="invoice_number">Nro Factura:</label>
                <input type="text" id="invoice_number" name="invoice_number" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-50" value="{{ old('invoice_number') }}" readonly>
                <span class="error-message">
                    @error('invoice_number')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- Fecha de Emisión -->
            <div class="input-container col-12 col-md-3">
                <label for="date">Fecha:</label>
                <input type="datetime-local" id="date" name="date" value="{{ old('date') }}" readonly>
                <span class="error-message">
                    @error('date')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- Cuf -->
            <div class="input-container col-12 col-md-6">
                <label for="cuf">CUF:</label>
                <input type="text" id="cuf" cuf="cuf" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-50" name="cuf" value="{{ old('cuf') }}" readonly>
                <span class="error-message">
                    @error('cuf')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- NIT -->
            <div class="input-container col-12 col-md-3">
                <label for="nit">NIT:</label>
                <input type="text" id="nit" name="nit" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-50" placeholder="Ingrese un nit" value="{{ old('nit') }}" readonly>
                <span class="error-message">
                    @error('nit')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- Razón social -->
            <div class="input-container col-12 col-md-9">
                <label for="company_name">Razón Social:</label>
                <input type="text" id="company_name" name="company_name" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-100" value="{{ old('company_name') }}" readonly>
                <span class="error-message">
                    @error('company_name')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- Total -->
            <div class="input-container col-12 col-md-3">
                <label for="total">Total Facturado:</label>
                <input type="text" id="total" name="total" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-50" value="{{ old('total') }}" readonly>
                <span class="error-message">
                    @error('total')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <!-- Estado -->
            <div class="input-container col-12 col-md-3">
                <label for="status">Estado:</label>
                <input type="text" id="status" name="status" oninput="evalInput(this)"
                    class="minLenght-0 maxLenght-50" placeholder="Ingrese un status" value="{{ old('status') }}" readonly>
                <span class="error-message">
                    @error('status')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <br>
            <div class="container-table col-12">
                <div id="detail_invoice"></div>
            </div>
            <br>
            <!-- Botón de envío -->
            <div class="input-container col-12">
                <input type="button" class="ui-button ui-btn-primary" value="Guardar" id="save">
            </div>
        </form>
        <div class="container-scan-button" id="container_scan_button">
            <div class="container-img">
                <img src="{{ URL::asset('img/interface/QrcodeLosTajibosExample.svg') }}" alt="">
            </div>
            <!-- Tipo de factura -->
            <form style="width: 190px">
                <div class="input-container col-12 col-md-12">
                    <label for="invoice_type">Tipo de factura a escanear:</label>
                    <select id="invoice_type" name="invoice_type" required>
                        <option value="">Seleccione un Tipo</option>
                        <option value="1">Bienes</option>
                        <option value="2">Servicios</option>
                        <option value="3">Asiento Preliminar</option>
                    </select>
                    <span class="error-message">
                        @error('invoice_type')
                            {{ $message }}
                        @enderror
                    </span>
                </div>
            </form>
            <button id="startButton" class="ui-button  ui-btn-primary">Escanear Código QR</button>
        </div>
        <div class="container-camera" id="container_camera">
            <div id="reader" style="width: 100%;  display: none;"></div>
            <div id="result" class="mt-3"></div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{ URL::asset('libs/html5-qr-code/html5-qrcode.js') }}"></script>

    <script type="module">
        let html5QrCode;
        let global_data;
        let invoice_type = 1;
        let isProcessing = false;

        import Mutable from "{{ URL::asset('libs/mutable.ts/dist/js/classes/mutable.js') }}";

        document.getElementById('startButton').addEventListener("click", () => {

            if (!document.getElementById('invoice_type').value) {
                Swal.fire({
                    title: "UPS!",
                    text: "Debe seleccionar un tipo de factura para escanear",
                    icon: "warning",
                });
                return;
            }
            startScanning();
        });
        document.getElementById('save').addEventListener("click", () => {
            saveProviderInvoice();
        });

        function buildTable(data) {
            global_data = data;
            new Mutable({
                container: "detail_invoice",
                data: data
            });
        }

        function startScanning() {
            invoice_type = document.getElementById('invoice_type').value;
            document.getElementById("container_scan_button").style.display = "none";
            document.getElementById("reader").style.display = "block";

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("reader");
            }

            navigator.mediaDevices.getUserMedia({
                    video: true
                })
                .then(stream => {
                    stream.getTracks().forEach(track => track.stop());
                    return navigator.mediaDevices.enumerateDevices();
                })
                .then(devices => {
                    const videoDevices = devices.filter(device => device.kind === "videoinput");

                    if (videoDevices.length === 0) {
                        throw new Error("No se encontró ninguna cámara en el dispositivo.");
                    }

                    const bestCamera = videoDevices[videoDevices.length - 1].deviceId || null;
                    if (!bestCamera) {
                        throw new Error("No se pudo obtener el ID de la cámara.");
                    }
                    const selectedDevice = videoDevices[videoDevices.length - 1];
                    const deviceId = selectedDevice.deviceId;
                    const label = selectedDevice.label.toLowerCase();
                    const isFrontCamera = label.includes("front");

                    // Configuración de la cámara
                    const config = {
                        fps: 10,
                        qrbox: {
                            width: 300,
                            height: 300
                        },
                        disableFlip: false
                    };

                    html5QrCode.start({
                            deviceId
                        }, config, handleScanSuccess)
                        .catch(err => {
                            console.error("Error al iniciar el escáner:", err);
                            closeForm();
                            Swal.fire({
                                title: "Error al iniciar el escáner",
                                text: "No se pudo acceder a la cámara. Revisa los permisos.",
                                icon: "error"
                            });
                        });
                })
                .catch(err => {
                    console.error("Error al acceder a la cámara:", err);
                    closeForm();
                    Swal.fire({
                        title: "Error",
                        text: err.message || "No se pudo obtener la lista de cámaras disponibles.",
                        icon: "error"
                    });
                });
        }

        function handleScanSuccess(decodedText, decodedResult) {
            if (isProcessing) {
                console.log("isProcessing");
                return;
            };
            isProcessing = true;
            BloquearPantalla("Leyendo desde impuestos...");
            fetch("{{ route('provider.invoice.siat.download') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        url: decodedText,
                        invoice_type: invoice_type
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data);
                    openForm();
                    if (data.status == 1) {
                        document.getElementById('invoice_number').value = data.data.invoice_number;
                        document.getElementById('date').value = data.data.datetime;
                        document.getElementById('cuf').value = data.data.cuf;
                        document.getElementById('nit').value = data.data.nit;
                        document.getElementById('company_name').value = data.data.company_name;
                        document.getElementById('total').value = data.data.total;
                        document.getElementById('status').value = data.data.status;
                        isGoodOrService(data.data.detail);
                        isInvalidInvoice(data.data);
                        if (invoice_type == 1) {
                            buildTable(data.data.detail);
                        }
                        DesbloquearPantalla();
                    } else {
                        throw new Error(data.message);
                        DesbloquearPantalla();
                    }

                })
                .catch(error => {
                    console.log(error);
                    closeForm();
                    Swal.fire({
                        title: "UPS!",
                        text: error.message,
                        icon: "error",
                    });
                }).finally(() => {
                    isProcessing = false;
                    DesbloquearPantalla();
                    stopScanning();
                });
        }

        function stopScanning() {
            html5QrCode.stop()
                .then(() => resetScanner())
                .catch(err => {
                    console.error("Error al detener el escáner: ", err);
                    resetScanner();
                });
        }

        function resetScanner() {
            document.getElementById("provider_invoice_form").style.display = "block";
            document.getElementById("reader").style.display = "none";
        }

        function saveProviderInvoice() {
            BloquearPantalla("Guardando factura...");
            const form = document.getElementById('provider_invoice_form');
            const formData = new FormData(form);
            let formValues = {};
            formData.forEach((value, key) => {
                formValues[key] = value;
            });
            if (invoice_type == 1) {
                formValues.detail = global_data.map(item => ({
                    ...item,
                    sub_total: item.sub_total.toString().replace(/,/g, '')
                }));
            } else {
                formValues.detail = [];
            }
            formValues.type = invoice_type;
            console.log(formValues);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch("{{ route('provider.invoice.store') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(formValues)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data);
                    if (data.status == 1) {
                        Swal.fire({
                            title: "Éxito!",
                            text: "Factura guardada correctamente.",
                            icon: "success"
                        });
                    } else if (data.status == 3) {
                        Swal.fire({
                            title: "UPS!",
                            text: data.message,
                            icon: "warning",
                        });
                    } else {
                        throw new Error(data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                    Swal.fire({
                        title: "Error!",
                        text: "Ocurrió un error al guardar la factura.",
                        icon: "error"
                    });
                }).finally(() => {
                    DesbloquearPantalla()
                    closeForm()
                });

        }

        function isGoodOrService(details) {
            if (invoice_type != 1) return;
            let message = invoice_type == 1 ?
                'Solicitó escanear una factura de "Bienes", pero se encontraron "Servicios". ¿Es correcto?' :
                'Solicitó escanear una factura de "Servicios", pero se encontraron "Bienes". ¿Es correcto?';
            let keyword = invoice_type == 1 ? "servicio" : "bien";
            if (details.some(item => item.um.toLowerCase().includes(keyword))) {
                Swal.fire({
                    title: "¡Cuidado!",
                    text: message,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#17bfc1",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#d33"
                }).then((result) => {
                    if (result.dismiss === Swal.DismissReason.cancel) {
                        location.reload();
                    }
                });
            }
        }

        function isInvalidInvoice(data) {
            if (data.status !== "VALIDA") {
                Swal.fire({
                    title: "¡UPS!",
                    text: "La factura que intenta escanear se encuentra INVALIDA",
                    icon: "warning",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#17bfc1",
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    location.reload();
                });
            }
        }

        function openForm() {
            document.getElementById("provider_invoice_form").style.display = "grid";
            document.getElementById("container_scan_button").style.display = "none";
            document.getElementById("container_camera").style.display = "none";
            document.getElementById('title').innerHTML = "Guardar Factura Proveedor";
        }

        function closeForm() {
            document.getElementById("provider_invoice_form").style.display = "none";
            document.getElementById("container_scan_button").style.display = "flex";
            document.getElementById("container_camera").style.display = "flex";
            document.getElementById('title').innerHTML = "Escanear Factura Proveedor";
        }
    </script>
@endsection
