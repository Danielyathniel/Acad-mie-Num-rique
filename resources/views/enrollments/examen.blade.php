@extends('apprenant.layouts.apprenant')

@section('title', 'Examen - ' . $matiere)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('apprenant.cours') }}">Mes cours</a></li>
<li class="breadcrumb-item"><a href="{{ route('apprenant.matiere', $matiereSlug) }}">{{ ucfirst($matiere) }}</a></li>
<li class="breadcrumb-item active">Examen</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card-stat">
            <div class="text-center mb-4">
                <h3>📝 Examen de {{ ucfirst($matiere) }}</h3>
                <p class="text-muted">Répondez à toutes les questions ci-dessous</p>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Vous avez 45 minutes pour compléter cet examen
                </div>
            </div>
            
            <form id="examForm" method="POST" action="{{ route('apprenant.examen.soumettre', $matiereSlug) }}">
                @csrf
                
                @foreach($questions as $index => $question)
                <div class="mb-4 p-3 border rounded">
                    <h6>Question {{ $index + 1 }}: {{ $question['text'] }}</h6>
                    <div class="mt-2">
                        @foreach($question['options'] as $optIndex => $option)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" 
                                   name="question_{{ $question['id'] }}" 
                                   value="{{ $option }}" 
                                   id="q{{ $question['id'] }}_opt{{ $optIndex }}" required>
                            <label class="form-check-label" for="q{{ $question['id'] }}_opt{{ $optIndex }}">
                                {{ $option }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg" onclick="return confirmSubmission()">
                        <i class="bi bi-send"></i> Soumettre ma copie
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Succès !</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-check-circle-fill text-success display-1"></i>
                <h4 class="mt-3">Votre fiche a été soumise avec succès !</h4>
                <p class="text-muted">Votre examen a été enregistré. Les résultats seront disponibles prochainement.</p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('apprenant.cours') }}" class="btn btn-primary">Retour aux cours</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmSubmission() {
        return confirm('Êtes-vous sûr de vouloir soumettre votre copie ? Vous ne pourrez plus modifier vos réponses.');
    }
    
    @if(session('exam_submitted'))
        $(document).ready(function() {
            $('#successModal').modal('show');
        });
    @endif
</script>
@endpush