<?php

namespace App\Support;

class NotificationText
{
    public static function body(array $data): string
    {
        if (($data['type'] ?? '') === 'ownership_claim') {
            $key = match ($data['body'] ?? '') {
                'وصل طلب إثبات ملكية جديد. راجع الإجابة قبل فتح التواصل.' => 'claim_received',
                'تم قبول إثبات الملكية. يمكنك الآن التواصل من صفحة البلاغ.' => 'claim_approved',
                'لم تتم الموافقة على إثبات الملكية. راجع حالة طلبك في صفحة البلاغ.' => 'claim_rejected',
                default => null,
            };

            return $key ? __('interface.'.$key) : ($data['body'] ?? '');
        }
        if (($data['type'] ?? '') === 'item_status' && isset($data['status'])) {
            return __('messages.status.'.$data['status']);
        }
        if (($data['type'] ?? '') === 'report_status' && isset($data['status'])) {
            return match ($data['status']) {
                'pending' => __('interface.pending_review'), 'reviewed' => __('interface.reviewed'),
                'accepted' => __('interface.accepted'), 'rejected' => __('interface.rejected'), default => $data['status'],
            };
        }

        return $data['body'] ?? '';
    }
}
