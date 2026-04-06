@extends('template.template')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('libs/mutable.ts/src/css/mutable.css') }}">
@endsection
@section('content')
    <div class="card mt-4 p-2">
        <div id="provider_invoice_table"></div>
    </div>
@endsection
@section('js')
    <script type="module">
        let data = @json($invoices);
        import Mutable from "{{ URL::asset('libs/mutable.ts/dist/js/classes/mutable.js') }}";

        function syncOneToSAP(id) {
            syncToSAP([id]);
        }

        function syncToSAP(ids = []) {
            BloquearPantalla("Sincronizando facturas con SAP");

            fetch("{{ route('provider.invoice.sync.SAP') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    },
                    body: JSON.stringify({
                        invoice_ids: ids
                    }),
                })
                .then(response => response.json()) // Convierte la respuesta a JSON
                .then(data => {
                    Swal.fire({
                        title: "Éxito!",
                        text: data.message,
                        icon: "success"
                    }).then(() => {
                        location.reload(); // Recarga solo después de cerrar la alerta
                    });

                    DesbloquearPantalla();
                })
                .catch(error => {
                    Swal.fire({
                        title: "UPS!",
                        text: "Algo salió terriblemente mal, contacte con soporte.",
                        icon: "error"
                    }).then(() => {
                        location.reload(); // Recarga solo después de cerrar la alerta
                    });

                    DesbloquearPantalla();
                });
        }

        new Mutable({
            container: "provider_invoice_table",
            data: data,
            options: {
                hideColumns: ["cuf", "id"],
                selectableAll: true,
                filterableAll: false,
                columns: [{
                    name: "sync_sap",
                    type: "text",
                    filter: false,
                    value: "",
                    render: function(param) {
                        if (param != "1") {
                            return `<i class="fad fa-clock"><i>`;
                        } else {
                            return `<i class="fad fa-check-circle"><i>`;
                        }
                    },
                }, ]
            },
            buttons: function(record) {
                return `
                <div class="mutable-container-buttons"> 
                    <a href="/facturas/proveedor/ver/${record.id}"><div class="mutable-container-buttons"> 
                    <button class='mutable-btn info'><i class='fad fa-eye'></i></button>
                    </div></a>
                    <button class='mutable-btn info sync-btn' data-id="${record.id}">
                        <i class='fad fa-sync'></i>
                    </button>
                    <button class='mutable-btn danger delete-btn' data-id="${record.id}">
                        <i class='fad fa-trash'></i>
                    </button>
                </div>`;
            },
            buttonsAux: [{
                content: "Sincronizar con SAP",
                classes: "",
                toltip: "Sincronizar",
                action: function(records) {
                    syncToSAP(records.map(record => record.id));
                },
            }, ],
        });
        document.getElementById("provider_invoice_table").addEventListener("click", function(event) {
            if (event.target.closest(".sync-btn")) {
                let id = event.target.closest(".sync-btn").dataset.id;
                syncOneToSAP(id);
            }
            if (event.target.closest(".delete-btn")) {
                let id = event.target.closest(".delete-btn").dataset.id;

                Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción eliminará la factura de forma permanente.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        BloquearPantalla("Eliminando factura");
                        fetch("{{ route('provider.invoice.delete') }}", {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute("content"),
                                },
                                body: JSON.stringify({
                                    invoice_id: id
                                }),
                            })
                            .then(response => response.json())
                            .then(data => {
                                console.log(data);
                                Swal.fire({
                                    title: "¡Éxito!",
                                    text: data.message,
                                    icon: "success"
                                }).then(() => {
                                    location.reload();
                                });
                                DesbloquearPantalla();
                            })
                            .catch(error => {
                                console.log(error);
                                Swal.fire({
                                    title: "¡UPS!",
                                    text: "Algo salió terriblemente mal, contacte con soporte.",
                                    icon: "error"
                                }).then(() => {
                                    location.reload();
                                });
                                DesbloquearPantalla();
                            });
                    }
                });
            }

        });
    </script>
@endsection
