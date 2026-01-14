<!-- Main Menu area start-->
<div class="main-menu-area mg-tb-40">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-tabs notika-menu-wrap menu-it-icon-pro">
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a
                            href="{{ Route::has('admin.dashboard') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.dashboard')) : '#' }}">
                            <i class="notika-icon notika-house"></i> {{ __('admin.Home') }}
                        </a>
                    </li>

                    {{-- إذا تفضل تعتمد على الأدوار --}}
                    @hasanyrole('admin|manager')
                        <li class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <a
                                href="{{ Route::has('admin.articles.index') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.articles.index')) : '#' }}">
                                <i class="notika-icon notika-bar-chart"></i>
                                {{ __('admin.Articles') }}
                                @php $cnt = \App\Models\Article::count(); @endphp
                                <span class="badge bg-light text-muted ms-1">{{ $cnt }}</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <a
                                href="{{ Route::has('admin.categories.index') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.categories.index')) : '#' }}">
                                <i class="notika-icon notika-windows"></i>
                                {{ __('admin.Categories') }}
                                @php $cnt = \App\Models\Category::count(); @endphp
                                <span class="badge bg-light text-muted ms-1">{{ $cnt }}</span>
                            </a>
                        </li>

                        @hasrole('admin')
                            <li
                                class="{{ request()->routeIs('admin.users.index', 'admin.users.create', 'admin.users.edit', 'admin.users.show') ? 'active' : '' }}">
                                <a
                                    href="{{ Route::has('admin.users.index') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.users.index')) : '#' }}">
                                    <i class="notika-icon notika-form"></i>
                                    {{ __('admin.Users') }}
                                    @php $cnt = \App\Models\User::count(); @endphp
                                    <span class="badge bg-light text-muted ms-1">{{ $cnt }}</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('admin.users.trash') ? 'active' : '' }}">
                                <a
                                    href="{{ Route::has('admin.users.trash') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.users.trash')) : '#' }}">
                                    <i class="notika-icon notika-form"></i>
                                    {{ __('admin.Deleted Users') }}
                                    @php $cnt = \App\Models\User::onlyTrashed()->count(); @endphp
                                    <span class="badge bg-light text-muted ms-1">{{ $cnt }}</span>
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('admin.roles.index') ? 'active' : '' }}">
                                <a
                                    href="{{ Route::has('admin.roles.index') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.roles.index')) : '#' }}">
                                    <i class="notika-icon notika-form"></i>
                                    {{ __('admin.Roles & Permissions') }}
                                    @php $cnt = Spatie\Permission\Models\Role::count(); @endphp
                                    <span class="badge bg-light text-muted ms-1">{{ $cnt }}</span>
                                </a>
                            </li>
                        @endhasrole

                        <li class="{{ request()->routeIs('admin.trash.*') ? 'active' : '' }}">
                            <a
                                href="{{ Route::has('admin.trash.index') ? LaravelLocalization::getLocalizedURL(app()->getLocale(), route('admin.trash.index')) : '#' }}">
                                <i class="notika-icon notika-support"></i>
                                {{ __('admin.Trash') }}
                                @php $trashCount = \App\Models\Article::onlyTrashed()->count(); @endphp
                                <span class="badge bg-danger ms-1">{{ $trashCount }}</span>
                            </a>
                        </li>
                    @endhasanyrole

                    <li>
                        <a data-toggle="tab" href="#Lang">
                            <i class="notika-icon notika-edit"></i>
                            {{ __('admin.Language') }}
                        </a>
                    </li>

                    <li>
                        <a data-toggle="tab" href="#Theme">
                            <i class="notika-icon notika-settings"></i>
                            {{ __('admin.Theme') }}
                        </a>
                    </li>

                </ul>

                <div class="tab-content custom-menu-content">
                    {{-- Language --}}
                    <div id="Lang" class="tab-pane notika-tab-menu-bg animated flipInX">
                        <ul class="notika-main-menu-dropdown">
                            @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <li>
                                    <a class="nav-link" rel="alternate" hreflang="{{ $localeCode }}"
                                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        {{ $properties['native'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Theme --}}
                    <div id="Theme" class="tab-pane notika-tab-menu-bg animated flipInX">
                        <ul class="notika-main-menu-dropdown">

                            {{-- Light Mode --}}
                            <li>
                                <a href="#" @click.prevent="dark = false">
                                    ☀️ {{ __('admin.Light Mode') }}
                                </a>
                            </li>

                            {{-- Dark Mode --}}
                            <li>
                                <a href="#" @click.prevent="dark = true">
                                    🌙 {{ __('admin.Dark Mode') }}
                                </a>
                            </li>

                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Main Menu area End-->
