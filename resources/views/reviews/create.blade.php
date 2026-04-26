<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h4 mb-0">Add review (MVP simulation)</h1>
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-secondary btn-sm">Back to reviews</a>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('reviews.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="company_id" class="form-label">Company</label>
                                <select
                                    id="company_id"
                                    name="company_id"
                                    class="form-select @error('company_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select a company...</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reviewer_name" class="form-label">Reviewer name (optional)</label>
                                <input
                                    type="text"
                                    id="reviewer_name"
                                    name="reviewer_name"
                                    class="form-control @error('reviewer_name') is-invalid @enderror"
                                    value="{{ old('reviewer_name') }}"
                                    placeholder="Jane Doe"
                                >
                                @error('reviewer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="platform" class="form-label">Platform</label>
                                <select
                                    id="platform"
                                    name="platform"
                                    class="form-select @error('platform') is-invalid @enderror"
                                    required
                                >
                                    <option value="manual" @selected(old('platform', 'manual') === 'manual')>Manual</option>
                                    <option value="google" @selected(old('platform') === 'google')>Google</option>
                                    <option value="trustpilot" @selected(old('platform') === 'trustpilot')>Trustpilot</option>
                                </select>
                                @error('platform')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating (optional)</label>
                                <input
                                    type="number"
                                    min="1"
                                    max="5"
                                    id="rating"
                                    name="rating"
                                    class="form-control @error('rating') is-invalid @enderror"
                                    value="{{ old('rating') }}"
                                >
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="review_text" class="form-label">Review text</label>
                                <textarea
                                    id="review_text"
                                    name="review_text"
                                    class="form-control @error('review_text') is-invalid @enderror"
                                    rows="5"
                                    required
                                >{{ old('review_text') }}</textarea>
                                @error('review_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Save review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
