<div>
    {{-- Filters --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

        <div class="d-flex" style="gap: 0.5rem;">
            <input
                type="text"
                class="form-control form-control-sm"
                placeholder="بحث..."
                wire:model.live.debounce.300ms="search"
            >

            <select class="form-select form-select-sm" wire:model.live="tag">
                <option value="">كل الوسوم</option>
                @foreach ($tags as $tagItem)
                    <option value="{{ $tagItem->name }}">#{{ $tagItem->name }}</option>
                @endforeach
            </select>
        </div>

    </div>

    {{-- Loading --}}
    <div wire:loading class="text-muted mb-3">
        جاري التحميل...
    </div>

    {{-- Articles --}}
    @if ($articles->isEmpty())
        <p class="text-muted">لا توجد مقالات</p>
    @else
        <div class="row">
            @foreach ($articles as $article)
                <div class="col-md-4 mb-4">
                    <div class="article-card p-3 h-100 d-flex flex-column justify-content-between">

                        <div>
                            <img src="{{ $article->image_url }}" class="img-fluid mb-2" alt="{{ $article->title }}">

                            <h5>{{ $article->title }}</h5>
                            <p class="text-muted mb-2">
                                {{ \Illuminate\Support\Str::limit($article->short_description ?? $article->content, 80) }}
                            </p>
                        </div>

                        <div>
                            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm text-white" style="background:#00C292;">
                                قراءة المزيد
                            </a>

                            <small class="text-muted d-block mt-2">
                                {{ $article->created_at->format('Y-m-d') }}
                            </small>

                            @if ($article->tags->isNotEmpty())
                                <div class="mt-2">
                                    @foreach ($article->tags as $t)
                                        <span class="badge bg-secondary">#{{ $t->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $articles->links() }}
        </div>
    @endif
</div>
