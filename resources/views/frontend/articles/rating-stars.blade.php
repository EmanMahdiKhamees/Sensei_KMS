@php
    // تقييم المستخدم الحالي (لو مسجل دخول)
    $userRating = auth()->check()
        ? optional($article->ratings->firstWhere('user_id', auth()->id()))->rate
        : null;

    // متوسط التقييم وعدد المقيمين
    $ratingsCount = $article->ratings_count ?? $article->ratings()->count();
    $avgRating    = round($article->ratings_avg_rate ?? $article->ratings()->avg('rate') ?? 0, 1);

    // متى نعتبر المتوسط "حقيقي"؟ مثلاً بعد 3 تقييمات
    $minForRealAverage = 3;

    $labels = [
        1 => __('frontend.rating.labels.1'),
        2 => __('frontend.rating.labels.2'),
        3 => __('frontend.rating.labels.3'),
        4 => __('frontend.rating.labels.4'),
        5 => __('frontend.rating.labels.5'),
    ];
@endphp

<div class="rating-container d-flex align-items-center">
    {{-- النجوم --}}
    <div class="rating-stars" data-article="{{ $article->id }}">
        @for($i = 1; $i <= 5; $i++)
            @php
                $filled = $userRating && $i <= $userRating;
            @endphp
            <span class="star"
                  data-value="{{ $i }}"
                  data-bs-toggle="tooltip"
                  data-bs-placement="top"
                  title="{{ $labels[$i] }}"
                  style="
                    cursor:pointer;
                    font-size:20px;
                    color:{{ $filled ? '#FFD700' : '#CCCCCC' }};
                  ">
                ★
            </span>
        @endfor
    </div>

    {{-- الفورم --}}
    @auth
        <form action="{{ route('ratings.store', $article->id) }}"
              method="POST"
              class="d-flex align-items-center ms-2"
              style="gap: 0.25rem;">
            @csrf

            <input type="hidden"
                   name="rate"
                   value="{{ $userRating ?? 0 }}"
                   id="ratingInput-{{ $article->id }}">

            <button type="submit"
                    class="btn btn-sm text-white"
                    style="background:#00C292;">
                {{ __('frontend.rating.button') }}
            </button>
        </form>
    @endauth

    {{-- النص الصغير بجانب التقييم --}}
    <small class="text-muted ms-2">
        @if($ratingsCount >= $minForRealAverage)
            {{ __('frontend.rating.avg_from', ['avg' => $avgRating, 'count' => $ratingsCount]) }}
        @elseif($ratingsCount > 0)
            @if($ratingsCount == 1)
                {{ __('frontend.rating.based_on_single') }}
            @else
                {{ __('frontend.rating.based_on_multi', ['count' => $ratingsCount]) }}
            @endif
        @else
            {{ __('frontend.rating.no_ratings') }}
        @endif
    </small>
</div>
