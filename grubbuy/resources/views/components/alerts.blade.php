@if(session('success'))
    <div class="gb-alert gb-alert-success" role="status">
        <x-icon name="check-circle" :size="18" />
        <div>{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="gb-alert gb-alert-danger" role="alert">
        <x-icon name="alert-circle" :size="18" />
        <div>{{ session('error') }}</div>
    </div>
@endif

@if(session('warning'))
    <div class="gb-alert gb-alert-warning" role="alert">
        <x-icon name="alert-circle" :size="18" />
        <div>{{ session('warning') }}</div>
    </div>
@endif

@if(session('info'))
    <div class="gb-alert gb-alert-info" role="status">
        <x-icon name="info" :size="18" />
        <div>{{ session('info') }}</div>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="gb-alert gb-alert-danger" role="alert">
        <x-icon name="x-circle" :size="18" />
        <div>
            <strong>Periksa kembali isian formulir:</strong>
            <ul style="margin: 4px 0 0; padding-left: 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
