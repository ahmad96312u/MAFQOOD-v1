<?php

namespace App\Notifications;

use App\Models\OwnershipClaim;
use Illuminate\Notifications\Notification;

class OwnershipClaimNotification extends Notification
{
    public function __construct(public OwnershipClaim $claim, public bool $forOwner) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'ownership_claim', 'item_id' => $this->claim->item_id, 'for_owner' => $this->forOwner,
            'body' => $this->forOwner ? 'وصل طلب إثبات ملكية جديد. راجع الإجابة قبل فتح التواصل.'
                : ($this->claim->status === 'approved' ? 'تم قبول إثبات الملكية. يمكنك الآن التواصل من صفحة البلاغ.' : 'لم تتم الموافقة على إثبات الملكية. راجع حالة طلبك في صفحة البلاغ.'),
        ];
    }
}
