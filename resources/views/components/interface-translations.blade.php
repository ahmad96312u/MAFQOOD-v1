@php
    $interfaceTranslations = \Illuminate\Support\Arr::only(__('interface'), ['show_field', 'hide_field', 'bag', 'phone', 'laptop', 'keys', 'wallet', 'id_card', 'watch', 'search_prompt', 'delete', 'make_read', 'action_failed', 'no_notifications_now', 'selected_files', 'list_separator', 'working', 'step_progress', 'max_images', 'max_image_size', 'permission_group_items']);
@endphp
<script type="application/json" id="interface-translations">@json($interfaceTranslations)</script>
