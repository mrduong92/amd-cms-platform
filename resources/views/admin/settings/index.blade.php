@extends('admin.layouts.app')

@section('title', 'Cài đặt')

@section('breadcrumb')
    <li class="breadcrumb-item active">Cài đặt</li>
@endsection

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" id="settings-form">
        @csrf
        <div class="row">
            <div class="col-lg-3 col-xl-2 mx-side d-none d-lg-block">
                <div class="list-group mx-secnav">
                    @foreach ($sections as $sec)
                        <a href="#sec-{{ $sec['id'] }}" class="list-group-item list-group-item-action py-2"><i class="bi {{ $sec['meta'][1] }} me-2"></i>{{ __($sec['meta'][0]) }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-9 col-xl-10">
                @foreach ($sections as $sec)
                    @php $settings = $sec['settings']; @endphp
                    <div class="card mx-sec" id="sec-{{ $sec['id'] }}">
                        <div class="card-header"><h3 class="card-title"><i class="bi {{ $sec['meta'][1] }} me-2"></i>{{ __($sec['meta'][2]) }}</h3></div>
                        <div class="card-body">
                        @foreach ($settings as $setting)
                            @php $key = $setting->key; $val = old($key, $setting->value); @endphp
                            @if ($setting->type === 'image')
                                @include('admin.partials.file-picker', ['id' => $key, 'name' => $key, 'value' => $setting->value, 'type' => 'image', 'label' => $setting->label ?? $key, 'help' => $setting->description])
                            @else
                                <div class="mb-3">
                                    @if ($setting->type === 'boolean')
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="{{ $key }}" name="{{ $key }}" value="1" @checked($val)>
                                            <label class="form-check-label fw-semibold" for="{{ $key }}">{{ $setting->label ?? $key }}</label>
                                        </div>
                                    @else
                                        <label for="{{ $key }}" class="form-label">{{ $setting->label ?? $key }}</label>
                                        @switch($setting->type)
                                            @case('textarea')
                                                <textarea class="form-control" id="{{ $key }}" name="{{ $key }}" rows="3">{{ $val }}</textarea>
                                                @break
                                            @case('code')
                                                <textarea class="form-control font-monospace" id="{{ $key }}" name="{{ $key }}" rows="5" spellcheck="false">{{ $val }}</textarea>
                                                @break
                                            @case('select')
                                                <select class="form-select" id="{{ $key }}" name="{{ $key }}">
                                                    @foreach (config('mixiang.setting_options.'.$key, []) as $ov => $ol)<option value="{{ $ov }}" @selected((string) $val === (string) $ov)>{{ $ol }}</option>@endforeach
                                                </select>
                                                @break
                                            @default
                                                <input type="{{ in_array($setting->type, ['email', 'url', 'number']) ? $setting->type : 'text' }}" class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ $val }}" @if ($setting->type === 'number') min="0" @endif>
                                        @endswitch
                                    @endif
                                    @if ($setting->description && $setting->type !== 'image')<small class="text-muted">{{ $setting->description }}</small>@endif
                                </div>
                            @endif
                        @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @include('admin.partials.publish-box', ['back' => route('admin.dashboard'), 'label' => 'Lưu cài đặt', 'form' => 'settings-form'])
    </form>
@endsection
