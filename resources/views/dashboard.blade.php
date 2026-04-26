<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h4 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">AI-powered review automation for all your companies.</p>
        </div>
    </x-slot>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Total reviews</h6>
                    <p class="display-6 mb-0">{{ $stats['total_reviews'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Pending reviews</h6>
                    <p class="display-6 mb-0">{{ $stats['pending_reviews'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Auto-posted reviews</h6>
                    <p class="display-6 mb-0">{{ $stats['auto_posted_reviews'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">Welcome to Replyo</h5>
                    <p class="text-secondary mb-3">
                        Automatiseer reviewreacties met AI, laat veilige reacties automatisch posten en stuur risicovolle feedback naar goedkeuring.
                    </p>
                    <div class="d-flex gap-2">
                        <a class="btn btn-primary" href="{{ route('reviews.create') }}">Add Review</a>
                        <a class="btn btn-outline-primary" href="{{ route('reviews.index') }}">Open Reviews</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">Automation flow</h5>
                    <ol class="mb-0">
                        <li>Nieuwe review komt binnen.</li>
                        <li>AI bepaalt sentiment + confidence.</li>
                        <li>AI schrijft een Nederlandse reactie.</li>
                        <li>Positief + hoge confidence + auto aan = direct posten.</li>
                        <li>Overige reviews gaan naar pending voor controle.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent reviews</h5>
                    <a href="{{ route('reviews.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
                </div>
                <div class="card-body p-0">
                    @if ($recentReviews->isEmpty())
                        <p class="text-muted mb-0 p-3">No reviews yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Company</th>
                                        <th>Review</th>
                                        <th>Sentiment</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentReviews as $review)
                                        <tr>
                                            <td>{{ $review->company->name }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($review->review_text, 90) }}</td>
                                            <td>
                                                <span class="badge {{ $review->sentiment_badge_class }}">
                                                    {{ ucfirst($review->sentiment) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $review->status_badge_class }}">
                                                    {{ ucfirst($review->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
