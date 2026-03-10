<div class="card mb-4">
    @if($image)
        <img src="{{ $image }}" class="card-img-top" alt="{{ $titre }}">
    @endif
    <div class="card-body">
        <h5 class="card-title">{{ $titre }}</h5>
        <p class="card-text">{{ $texte }}</p>
        <a href="{{ $url }}" class="btn btn-primary">Lire la suite</a>
    </div>
</div>
