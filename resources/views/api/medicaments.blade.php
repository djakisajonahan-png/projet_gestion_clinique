@extends('layouts.admin')

@section('title', 'API Médicaments')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-database me-2"></i> Rechercher un médicament (OpenFDA)</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ url('/api-medicaments') }}" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="nom" id="nom" class="form-control" placeholder="Ex: Paracetamol, Aspirin, Ibuprofen..." value="{{ request('nom') }}" required>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button>
                        </div>
                    </form>

                    <div id="resultat">
                        @if(request('nom'))
                            <div class="text-center">
                                <i class="fas fa-spinner fa-spin fa-2x"></i> Chargement...
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var drugName = document.getElementById('nom') ? document.getElementById('nom').value : '';
    if (drugName !== '') {
        var url = "https://api.fda.gov/drug/label.json?search=openfda.brand_name:\"" + encodeURIComponent(drugName) + "\"&limit=1";
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                var html = '';
                if (data.results && data.results.length > 0) {
                    var result = data.results[0];
                    html = '<div class="alert alert-info">';
                    html += '<h5><i class="fas fa-capsules"></i> ' + (result.openfda.brand_name ? result.openfda.brand_name[0] : drugName) + '</h5><hr>';
                    if (result.indications_and_usage) html += '<strong>Indications :</strong> ' + result.indications_and_usage[0] + '<br>';
                    if (result.warnings) html += '<strong>Avertissements :</strong> ' + result.warnings[0] + '<br>';
                    if (result.adverse_reactions) html += '<strong>Effets indésirables :</strong> ' + result.adverse_reactions[0];
                    html += '</div>';
                } else {
                    html = '<div class="alert alert-warning">Aucune information trouvée pour "' + drugName + '". Vérifiez l\'orthographe (nom en anglais).</div>';
                }
                document.getElementById('resultat').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('resultat').innerHTML = '<div class="alert alert-danger">Erreur de connexion à l\'API. Vérifiez votre Internet.</div>';
            });
    }
</script>
@endsection