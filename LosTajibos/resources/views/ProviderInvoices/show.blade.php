@extends('template.template')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('libs/mutable.ts/src/css/mutable.css') }}">
@endsection
@section('content')
    <br>
    <a href="#" id="back-to-invoices" class="ui-button  ui-btn-primary">Volver</a>
    <div class="card mt-4 pt-5 pb-5" style="padding-left: 15%; padding-right:15%">
        <div class="title center" id="title">
            Factura Proveedor
        </div>
        <form class="row" id="provider_invoice_form" onsubmit="return false;">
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
            <!-- Estdo -->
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
        </form>
    </div>
@endsection
@section('js')
    <script src="{{ URL::asset('libs/html5-qr-code/html5-qrcode.js') }}"></script>

    <script type="module">
        import Mutable from "{{ URL::asset('libs/mutable.ts/dist/js/classes/mutable.js') }}";
        const invoice = @json($invoice);
        loadForm(invoice);

        function buildTable(data) {
            let global_data = data;
            new Mutable({
                container: "detail_invoice",
                data: global_data
            });
        }

        function loadForm(invoice) {
            BloquearPantalla("Leyendo desde impuestos...");
            document.getElementById('invoice_number').value = invoice.invoice_number;
            document.getElementById('date').value = invoice.datetime;
            document.getElementById('cuf').value = invoice.cuf;
            document.getElementById('nit').value = invoice.nit;
            document.getElementById('company_name').value = invoice.company_name;
            document.getElementById('total').value = invoice.total;
            document.getElementById('status').value = invoice.status;
            buildTable(invoice.details);
            DesbloquearPantalla();
        }

        document.getElementById('back-to-invoices').addEventListener('click', function(event) {
            event.preventDefault();
            window.history.back();
        });
    </script>
@endsection
