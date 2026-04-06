@extends('template.template')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('libs/mutable.ts/src/css/mutable.css') }}">
@endsection
@section('content')
    <br>
    <a href="{{ route('homologation.create') }}" class="ui-button  ui-btn-primary">Nueva homologación</a>
    <div class="card mt-4 p-2">
        <div id="homologation_table"></div>
    </div>
@endsection
@section('js')
    <script type="module">
        let data = @json($homologations);
        import Mutable from "{{ URL::asset('libs/mutable.ts/dist/js/classes/mutable.js') }}";
        new Mutable({
            container: "homologation_table",
            data: data,
            buttons: function(record) {
                return `
                <div class="mutable-container-buttons"> 
                    <div class="mutable-container-buttons"> 
                    <a href="/homologaciones/edit/${record.id}">
                    <button class='mutable-btn info'><i class='fad fa-edit'></i></button>
                    </a>
                    <button class='mutable-btn danger delete-btn' data-id="${record.id}"><i class='fad fa-trash'></i></button>
                    </div>
                </div>`;
            },
        });

        document.getElementById("homologation_table").addEventListener("click", function(event) {
            if (event.target.closest(".delete-btn")) {
                let id = event.target.closest(".delete-btn").dataset.id;
                Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción eliminará la homologación de forma permanente.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        BloquearPantalla("Eliminando homologación");
                        fetch("{{ route('homologation.delete') }}", {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute("content"),
                                },
                                body: JSON.stringify({
                                    id: id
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
