@props(['report', 'compact' => false])
@foreach(\App\Enums\ReportAction::cases() as $action)
    @if($action->canBeUsedBy(auth('admin')->user(), $report))
        <form method="POST" action="{{ route('admin.reports.action', $report) }}" class="inline"
            @if($action === \App\Enums\ReportAction::DeleteItem) onsubmit="return confirm(@js(__('interface.permanently_delete_this_item')))" @endif>
            @csrf
            <input type="hidden" name="action" value="{{ $action->value }}">
            <button type="submit" class="{{ $compact ? 'admin-icon-button' : 'admin-button admin-button-secondary' }}" title="{{ $action->label() }}" aria-label="{{ $action->label() }}">
                <i class="fa-solid {{ $action->icon() }}" aria-hidden="true"></i>
                @unless($compact) {{ $action->label() }} @endunless
            </button>
        </form>
    @endif
@endforeach
