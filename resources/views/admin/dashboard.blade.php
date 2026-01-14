@extends('admin.layouts.admin')

@section('title', __('admin.Admin Dashboard'))

@section('content')
    <div class="notika-status-area">
        <div class="container">
            <div class="row">

                {{-- Published --}}
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <div class="wb-traffic-inner notika-shadow">
                        <div class="website-traffic-ctn">
                            <h2><span class="counter">{{ $publishedCount }}</span></h2>
                            <p>{{ __('admin.Published') }}</p>
                        </div>
                        <div class="sparkline-bar-stats1">
                            {{ implode(',', $sparklinePublished) }}
                        </div>
                    </div>
                </div>

                {{-- All Articles --}}
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <div class="wb-traffic-inner notika-shadow">
                        <div class="website-traffic-ctn">
                            <h2><span class="counter">{{ $articlesCount }}</span></h2>
                            <p>{{ __('admin.Articles') }}</p>
                        </div>
                        <div class="sparkline-bar-stats2">
                            {{ implode(',', $sparklineArticles) }}
                        </div>
                    </div>
                </div>

                {{-- Users --}}
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <div class="wb-traffic-inner notika-shadow">
                        <div class="website-traffic-ctn">
                            <h2><span class="counter">{{ $usersCount }}</span></h2>
                            <p>{{ __('admin.Users') }}</p>
                        </div>
                        <div class="sparkline-bar-stats3">
                            {{ implode(',', $sparklineUsers) }}
                        </div>
                    </div>
                </div>

                {{-- Pending --}}
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <div class="wb-traffic-inner notika-shadow">
                        <div class="website-traffic-ctn">
                            <h2><span class="counter">{{ $pendingCount }}</span></h2>
                            <p>{{ __('admin.Pending') }}</p>
                        </div>
                        <div class="sparkline-bar-stats4">
                            {{ implode(',', $sparklinePending) }}
                        </div>
                    </div>
                </div>

                {{-- Categories --}}
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <div class="wb-traffic-inner notika-shadow">
                        <div class="website-traffic-ctn">
                            <h2><span class="counter">{{ $categoriesCount }}</span></h2>
                            <p>{{ __('admin.Categories') }}</p>
                        </div>
                        <div class="sparkline-bar-stats5">
                            {{ implode(',', $sparklineCategories) }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- ===== Top Articles Row ===== --}}
            <div class="row mt-4" style="margin-top: 100px">

                @foreach ([['title' => __('admin.Top Rated Today'), 'data' => $topToday, 'id' => 'topDay'], ['title' => __('admin.Top Rated This Week'), 'data' => $topWeek, 'id' => 'topWeek'], ['title' => __('admin.Top Rated This Month'), 'data' => $topMonth, 'id' => 'topMonth']] as $chart)
                    <div class="col-lg-4 col-md-12">
                        <div class="notika-shadow">
                            <h4 class="mb-2">{{ $chart['title'] }}</h4>
                            <canvas id="{{ $chart['id'] }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ===== Growth Row ===== --}}
            <div class="row mt-4" style="margin-top: 100px; margin-bottom: 100px">

                <div class="col-lg-6 col-md-12">
                    <div class="notika-shadow">
                        <h4>{{ __('admin.User Growth (Last 7 Days)') }}</h4>
                        <canvas id="usersGrowth"></canvas>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="notika-shadow">
                        <h4>{{ __('admin.Articles Growth (Last 7 Days)') }}</h4>
                        <canvas id="articlesGrowth"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            const renderBar = (id, labels, data, articleIds) => {
                const el = document.getElementById(id);
                if (!el) return;

                new Chart(el, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            data,
                            backgroundColor: '#00c292'
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                min: 0,
                                max: 5
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        onClick: (evt, elements) => {
                            if (!elements.length) return;

                            const index = elements[0].index;
                            const articleId = articleIds[index];

                            if (articleId) {
                                window.location.href = `/admin/articles/${articleId}`;
                            }
                        }
                    }
                });
            };

            renderBar('topDay',
                @json($topToday->pluck('title')),
                @json($topToday->pluck('avg')),
                @json($topToday->pluck('id'))
            );

            renderBar('topWeek',
                @json($topWeek->pluck('title')),
                @json($topWeek->pluck('avg')),
                @json($topWeek->pluck('id'))
            );

            renderBar('topMonth',
                @json($topMonth->pluck('title')),
                @json($topMonth->pluck('avg')),
                @json($topMonth->pluck('id'))
            );

            new Chart(document.getElementById('usersGrowth'), {
                type: 'line',
                data: {
                    labels: @json($last7Days->map(fn($d) => \Carbon\Carbon::parse($d)->format('D'))),
                    datasets: [{
                        label: '{{ __('admin.Users') }}',
                        data: @json($usersChart),
                        borderColor: '#01c0c8',
                        backgroundColor: 'rgba(1,192,200,0.15)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5
                    }]
                }
            });

            new Chart(document.getElementById('articlesGrowth'), {
                type: 'line',
                data: {
                    labels: @json($last7Days->map(fn($d) => \Carbon\Carbon::parse($d)->format('D'))),
                    datasets: [{
                        label: '{{ __('admin.Articles') }}',
                        data: @json($articlesChart),
                        borderColor: '#fb9678',
                        backgroundColor: 'rgba(251,150,120,0.15)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5
                    }]
                }
            });
        </script>
    @endpush

@endsection
