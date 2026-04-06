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

        new Mutable({
            container: "provider_invoice_table",
            data: data,
            options: {
                hideColumns: ["cuf", "id"],
                filterableAll: false,
                columns: [{
                    name: "sync_sap",
                    type: "text",
                    filter: false,
                    value: "",
                    render: function(param) {
                        if (param != "1") {
                            return `<i class="fad fa-times-circle"><i>`;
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
                     <button class='mutable-btn success reactivate-btn' data-id="${record.id}">
                            <i class='far fa-sync'></i>
                        </button>
                </div>`;
            }
        });

        document.getElementById("provider_invoice_table").addEventListener("click", function(event) {
            if (event.target.closest(".reactivate-btn")) {
                let id = event.target.closest(".reactivate-btn").dataset.id;

                Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción reactivará la factura nuevamente.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Sí, reactivar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        BloquearPantalla("Reactivando factura");
                        fetch("{{ route('provider.invoice.reactivate') }}", {
                                method: "POST",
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
                            }).finally(()=>{
                                DesbloquearPantalla();
                            });
                    }
                });
            }

        });
    </script>
@endsection
