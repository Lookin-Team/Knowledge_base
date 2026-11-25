@extends('layouts.simple')
@section('body')
<div class="container small">
    @include('settings.parts.navbar', ['selected' => 'lookin-privacy'])
    <main class="card content-wrap">
        <h1>История в профилях</h1>
        <p>Администраторы всегда видят блок «Недавние действия» в профилях участников.</p>
        <form method="post" action="{{ url('/settings/lookin-privacy') }}">
            {!! csrf_field() !!}
            @include('form.toggle-switch', ['name' => 'show_profile_activity', 'value' => $visible, 'label' => 'Показывать историю в профилях остальным участникам'])
            <p class="text-muted">Когда выключено, блок скрыт от всех остальных, даже в собственном профиле. Когда включено, участники видят действия только по материалам, доступным им по правам.</p>
            <p class="text-muted">Настройка относится к блоку истории в профилях. Права на материалы и другие ленты активности она не меняет.</p>
            <button type="submit" class="button">Сохранить</button>
        </form>
    </main>
</div>
@endsection
