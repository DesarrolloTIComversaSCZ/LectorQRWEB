@extends('template.template')
@section('content')
    <div class="card mt-5 pb-7">
        <div class="header pt-3 pl-4 pb-1">
            Nuevo usuario
        </div>
        <div class="body p-4">
            <div class="flex-justify-center">
                <form class="row align-center" style="max-width:500px !important;" method="POST"
                    action="{{ route('user.store') }}">
                    @csrf
                    <!-- Nombre -->
                    <div class="input-container col-12 col-md-12">
                        <label for="name">Nombre:</label>
                        <input type="text" id="name" name="name" oninput="evalInput(this)"
                            class="minLenght-0 maxLenght-50" placeholder="Ingrese un nombre" autocomplete="off"
                            value="{{ old('name') }}">
                        <span class="error-message">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <!-- Email -->
                    <div class="input-container col-12 col-md-12">
                        <label for="email">Email:</label>
                        <input type="text" id="email" name="email" oninput="evalInput(this)"
                            class="minLenght-0 maxLenght-50" placeholder="Ingrese un email" autocomplete="off"
                            value="{{ old('email') }}">
                        <span class="error-message">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <!-- Rol -->
                    <div class="input-container col-12 col-md-12">
                        <label for="role_id">Rol:</label>
                        <select id="role_id" name="role_id" required wire:model="role_id">
                            <option value="">Seleccione un rol</option>
                            <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>Administrador</option>
                            <option value="3" {{ old('role_id') == 3 ? 'selected' : '' }}>Escaneador</option>
                        </select>
                        <span class="error-message">
                            @error('role_id')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <br>
                    <!-- Botón de envío -->
                    <div class="input-container col-12">
                        <input type="submit" class="ui-button  ui-btn-primary" value="Guardar">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
