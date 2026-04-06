@extends('template.template')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('libs/mutable.ts/src/css/mutable.css') }}">
@endsection
@section('content')
    <div class="card mt-4 p-5">
        <div id="user_table"></div>
    </div>
@endsection
@section('js')
    <script src="{{ URL::asset('libs/sweetalert2/sweetalert2-v11.js') }}"></script>

    <script type="module">
        let data = @json($users);
        import Mutable from "{{ URL::asset('libs/mutable.ts/dist/js/classes/mutable.js') }}";

        document.getElementById('user_table').addEventListener('click', function(event) {
            if (event.target.closest('.statusButton')) {
                const userId = event.target.closest('.statusButton').getAttribute('data-user-id');
                const userStatus = event.target.closest('.statusButton').getAttribute('data-user-status');

                changeStatusUser(userId, userStatus);
            }
            if (event.target.closest('.resetPasswordButton')) {
                const userId = event.target.closest('.resetPasswordButton').getAttribute('data-user-id');
                resetPassword(userId);
            }
        });

        function changeStatusUser(id, status) {
            const action = status == 1 ? "desactivar" : "activar";
            const pastAction = status === 1 ? "desactivado" : "activado";

            Swal.fire({
                title: `¿Estás seguro?`,
                text: `Esto ${action}á al usuario con ID ${id}.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: `Sí, ${action}`,
            }).then((result) => {
                if (result.isConfirmed) {
                    // prettier-ignore
                    let url = status == 1 ? `usuario/disable` : `usuario/enable`;
                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content");
                    fetch(url, {
                            method: "POST",
                            body: JSON.stringify({
                                id: id,
                            }),
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": csrfToken,
                            },
                        })
                        .then((response) => {
                            return response.json().then((data) => ({
                                status: response.status,
                                ok: response.ok,
                                body: data,
                            }));
                        })
                        .then((result) => {
                            if (result.ok) {
                                if (result.body.code == "SUCCESS") {
                                    Swal.fire({
                                        title: `${pastAction.charAt(0).toUpperCase() + pastAction.slice(1)}`,
                                        text: result.body.message,
                                        icon: "success",
                                    });
                                    setTimeout(() => {
                                        location.reload();
                                    }, 1000);
                                } else {
                                    Swal.fire({
                                        title: "¡Oops!",
                                        text: result.body.message || "No se pudo completar la acción.",
                                        icon: "warning",
                                    });
                                }
                            }
                        })
                        .catch((error) => {
                            console.error("Fetch error:", error);
                            Swal.fire({
                                title: "Error",
                                text: "Ocurrió un problema al procesar la solicitud.",
                                icon: "error",
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        });

                }
            });
        }

        function resetPassword(id) {
            Swal.fire({
                title: "¿Estas seguro?",
                text: "Esto restablecerá la contraseña del usuario a una por defecto ",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Restablecer"
            }).then((result) => {
                if (result.isConfirmed) {
                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content");
                    fetch(`{{ route('password.request.reset') }}`, {
                            method: "POST",
                            body: JSON.stringify({
                                id: id,
                            }),
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": csrfToken,
                            },
                        })
                        .then((response) => {
                            return response.json().then((data) => ({
                                status: response.status,
                                ok: response.ok,
                                body: data,
                            }));
                        })
                        .then((result) => {
                            if (result.ok) {
                                if (result.body.code == "SUCCESS") {
                                    Swal.fire({
                                        title: `Restablecida!`,
                                        text: result.body.message,
                                        icon: "success",
                                    });
                                } else {
                                    Swal.fire({
                                        title: "¡Oops!",
                                        text: result.body.message || "No se pudo completar la acción.",
                                        icon: "warning",
                                    });
                                }
                            }
                        })
                        .catch((error) => {
                            Swal.fire({
                                title: "Error",
                                text: "Ocurrió un problema al procesar la solicitud.",
                                icon: "error",
                            });
                            // setTimeout(() => {
                            //     location.reload();
                            // }, 1000);
                        });
                }
            });
        }

        new Mutable({
            container: "user_table",
            data: data,
            options: {
                filterableAll: false,
                columns: [{
                    name: "status",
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
                const statusToggle = `  <button class='mutable-btn ${record.status == 1 ? 'danger' : 'success'} statusButton' data-user-id="${record.id}" data-user-status="${record.status}">
                                            <i class='fad ${record.status == 1 ? 'fa-ban' : 'fa-check'}'></i>
                                        </button>`;
                return `<div class="mutable-container-buttons"> 
                    <button class='mutable-btn success resetPasswordButton' data-user-id="${record.id}"><i class='fad fa-key'></i></button>
                    ${statusToggle}
                </div>`;
            },
        });
    </script>
    @if (session('response'))
        @php
            $response = json_decode(session('response'), true);
        @endphp
        <script>
            Swal.fire({
                title: "{{ $response['code'] === 'SUCCESS' ? '¡Genial!' : 'Oops!' }}",
                text: "{{ $response['message'] }}",
                icon: "{{ $response['code'] === 'SUCCESS' ? 'success' : 'error' }}",
            });
        </script>
    @endif
@endsection
