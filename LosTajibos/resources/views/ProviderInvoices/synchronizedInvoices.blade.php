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
                </div>`;
            }
        });
    </script>
@endsection
