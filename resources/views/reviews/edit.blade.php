<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h4 mb-0">Edit AI reply</h1>
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-secondary btn-sm">Back to reviews</a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h2 class="h6">Original review</h2>
                    <p class="mb-2">{{ $review->review_text }}</p>
                    <p class="small text-muted mb-0">
                        {{ $review->company->name }} · {{ ucfirst($review->platform) }}
                        @if ($review->rating)
                            · {{ $review->rating }}/5
                        @endif
                    </p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('reviews.update', $review) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="ai_reply" class="form-label">AI reply</label>
                            <textarea id="ai_reply" name="ai_reply" rows="6" class="form-control @error('ai_reply') is-invalid @enderror" required>{{ old('ai_reply', $review->ai_reply) }}</textarea>
                            @error('ai_reply')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
