<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h4 mb-1">Reviews</h1>
                <p class="text-muted mb-0">Analyze, generate and manage replies for all incoming feedback.</p>
            </div>
            <a href="{{ route('reviews.create') }}" class="btn btn-primary">Add review</a>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        @if ($reviews->isEmpty())
                            <div class="p-4 text-center text-muted">
                                No reviews yet. Add your first review to start AI automation.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Company</th>
                                            <th>Review</th>
                                            <th>Sentiment</th>
                                            <th>AI Reply</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reviews as $review)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold">{{ $review->company->name }}</div>
                                                    <div class="small text-muted text-uppercase">{{ $review->platform }}</div>
                                                </td>
                                                <td style="max-width: 320px;">
                                                    <div>{{ \Illuminate\Support\Str::limit($review->review_text, 180) }}</div>
                                                    <div class="small text-muted mt-1">
                                                        by {{ $review->reviewer_name ?: 'Anonymous' }}
                                                        @if ($review->rating)
                                                            • {{ $review->rating }}/5
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $review->sentiment_badge_class }}">
                                                        {{ ucfirst($review->sentiment) }}
                                                    </span>
                                                    <div class="small text-muted mt-1">
                                                        Confidence: {{ $review->confidence_score }}%
                                                    </div>
                                                </td>
                                                <td style="max-width: 320px;">
                                                    @if ($review->ai_reply)
                                                        <div>{{ \Illuminate\Support\Str::limit($review->ai_reply, 180) }}</div>
                                                    @else
                                                        <span class="text-muted">Not generated yet</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge {{ $review->status_badge_class }}">
                                                        {{ ucfirst($review->status) }}
                                                    </span>
                                                    @if ($review->is_auto_posted)
                                                        <span class="badge text-bg-info ms-1">Auto</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                        <form method="POST" action="{{ route('reviews.generate-reply', $review) }}" class="generate-reply-form">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                                                <span class="default-text">Generate reply</span>
                                                                <span class="loading-text d-none">Generating...</span>
                                                            </button>
                                                        </form>

                                                        @if ($review->status !== \App\Models\Review::STATUS_POSTED && $review->ai_reply)
                                                            <form method="POST" action="{{ route('reviews.approve-and-post', $review) }}">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-sm">Approve &amp; Post</button>
                                                            </form>
                                                        @endif

                                                        <a href="{{ route('reviews.edit', $review) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                                                    </div>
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
    </div>
</x-app-layout>
