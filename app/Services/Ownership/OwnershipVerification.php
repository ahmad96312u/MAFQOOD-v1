<?php

namespace App\Services\Ownership;

use App\Models\Item;
use App\Models\OwnershipClaim;
use App\Models\User;
use App\Notifications\OwnershipClaimNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OwnershipVerification
{
    public function submit(Item $item, User $claimant, string $answer): OwnershipClaim
    {
        $claim = DB::transaction(function () use ($item, $claimant, $answer) {
            $item = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();
            abort_unless($item->type === 'found' && $item->status === 'active', 422, __('interface.this_report_is_not_currently_accepting_ownership_claims'));
            abort_if((int) $item->user_id === (int) $claimant->id, 403);
            if (blank($item->verification_question)) {
                throw ValidationException::withMessages(['answer' => __('interface.the_report_author_has_not_added_an_ownership')]);
            }
            $claim = $item->ownershipClaims()->where('user_id', $claimant->id)->first();
            if ($claim && $claim->question === $item->verification_question && $claim->status !== 'rejected') {
                throw ValidationException::withMessages(['answer' => __('interface.you_already_have_a_pending_or_approved_claim')]);
            }

            return $item->ownershipClaims()->updateOrCreate(['user_id' => $claimant->id], [
                'question' => $item->verification_question, 'answer' => $answer,
                'status' => 'pending', 'decision_note' => null, 'reviewed_at' => null,
            ]);
        });
        $item->user->notify(new OwnershipClaimNotification($claim, true));

        return $claim;
    }

    public function decide(OwnershipClaim $claim, User $reviewer, string $decision, ?string $note): OwnershipClaim
    {
        $claim = DB::transaction(function () use ($claim, $reviewer, $decision, $note) {
            $item = Item::whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $item->user_id === (int) $reviewer->id, 403);
            $claim = OwnershipClaim::whereKey($claim->id)->lockForUpdate()->firstOrFail();
            if ($claim->status !== 'pending' || $item->type !== 'found' || $claim->question !== $item->verification_question) {
                throw ValidationException::withMessages(['decision' => __('interface.the_question_changed_or_the_claim_was_already')]);
            }
            $claim->update(['status' => $decision === 'approve' ? 'approved' : 'rejected', 'decision_note' => $note, 'reviewed_at' => now()]);

            return $claim;
        });
        $claim->user->notify(new OwnershipClaimNotification($claim, false));

        return $claim;
    }
}
