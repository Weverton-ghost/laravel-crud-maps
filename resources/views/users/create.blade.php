@extends('layouts.admin')

@section('content')
    <div class="card mt-4 mb-4 border-light shadow">
        <div class="card-header hstack gap-2">
            <span>Cadastrar Usuário</span>
            <span class="ms-auto d-sm-flex flex-row">
                <a href="{{ route('user.index') }}" class="btn btn-info btn-sm me-1">Listar</a>
            </span>
        </div>

        <div class="card-body">
            <x-alert />

            <form action="{{ route('user-store') }}" method="POST" class="row g-3">
                @csrf
                @method('POST')

                <h5 class="mt-4">Dados Pessoais</h5>
                <div class="col-md-12">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="Nome completo" value="{{ old('name') }}">
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Melhor e-mail" value="{{ old('email') }}">
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Mínimo 6 caracteres">
                </div>

                <hr class="mt-5">
                <h5 class="mb-3">Endereço (Google Maps)</h5>

                <div class="col-md-12">
                    <label for="autocomplete" class="form-label fw-bold text-primary">Pesquisar Endereço no Mapa</label>
                    <input type="text" id="autocomplete" class="form-control border-primary" placeholder="Comece a digitar a rua ou local...">
                </div>

                <div class="col-md-3">
                    <label for="cep" class="form-label">CEP</label>
                    <input type="text" name="cep" class="form-control" id="cep" value="{{ old('cep') }}">
                </div>

                <div class="col-md-7">
                    <label for="logradouro" class="form-label">Rua</label>
                    <input type="text" name="logradouro" class="form-control" id="logradouro" value="{{ old('logradouro') }}">
                </div>

                <div class="col-md-2">
                    <label for="numero" class="form-label">Número</label>
                    <input type="text" name="numero" class="form-control" id="numero" value="{{ old('numero') }}">
                </div>

                <div class="col-md-5">
                    <label for="bairro" class="form-label">Bairro</label>
                    <input type="text" name="bairro" class="form-control" id="bairro" value="{{ old('bairro') }}">
                </div>

                <div class="col-md-5">
                    <label for="cidade" class="form-label">Cidade</label>
                    <input type="text" name="cidade" class="form-control" id="cidade" value="{{ old('cidade') }}">
                </div>

                <div class="col-md-2">
                    <label for="estado" class="form-label">UF</label>
                    <input type="text" name="estado" class="form-control" id="estado" value="{{ old('estado') }}">
                </div>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-success">Cadastrar Usuário e Endereço</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function initAutocomplete() {
        const input = document.getElementById('autocomplete');
        const autocomplete = new google.maps.places.Autocomplete(input);

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();

            if (!place.geometry) return;

            // Preenche Latitude e Longitude
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();

            // Limpa campos antes de preencher
            document.getElementById('logradouro').value = '';
            document.getElementById('bairro').value = '';
            document.getElementById('cidade').value = '';
            document.getElementById('estado').value = '';
            document.getElementById('cep').value = '';

            // Mapeia os componentes do endereço do Google para os seus inputs
            place.address_components.forEach(component => {
                const type = component.types[0];
                if (type === 'route') document.getElementById('logradouro').value = component.long_name;
                if (type === 'sublocality_level_1') document.getElementById('bairro').value = component.long_name;
                if (type === 'locality') document.getElementById('cidade').value = component.long_name;
                if (type === 'administrative_area_level_1') document.getElementById('estado').value = component.short_name;
                if (type === 'postal_code') document.getElementById('cep').value = component.long_name;
            });
        });
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAKhZBpiGe25CbJGeTNf5B0lDZgfJ5cXZs&libraries=places&callback=initAutocomplete" async defer></script>
@endpush
