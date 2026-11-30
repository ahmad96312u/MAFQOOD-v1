<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\OwnershipClaimRequest;
use App\Models\Item;
use App\Models\OwnershipClaim;
use App\Services\Ownership\OwnershipVerification;
use Illuminate\Http\Request;

class OwnershipClaimController extends Controller
{
    public function index(Request $request, Item $item)
    {
        abort_unless((int) $item->user_id === (int) $request->user()->id, 403);
        $claims = $item->ownershipClaims()->with('user')->latest()->paginate(15);

        return response()->view('user.ownership-claims.index', compact('item', 'claims'))->header('Cache-Control', 'private, no-store');
    }

    public function store(OwnershipClaimRequest $request, Item $item, OwnershipVerification $verification)
    {
        $verification->submit($item, $request->user(), $request->validated('answer'));

        return back()->with('success', __('interface.your_answer_was_sent_to_the_report_author'));
    }

    public function decide(Request $request, OwnershipClaim $claim, OwnershipVerification $verification)
    {
        abort_unless((int) $claim->item?->user_id === (int) $request->user()->id, 403);
        $data = $request->validate(['decision' => ['required', 'in:approve,reject'], 'decision_note' => ['nullable', 'string', 'max:500']]);
        $verification->decide($claim, $request->user(), $data['decision'], $data['decision_note'] ?? null);

        return back()->with('success', $data['decision'] === 'approve' ? __('interface.the_claim_was_approved_and_contact_is_now') : __('interface.the_claim_was_rejected_contact_remains_locked'));
    }

    public function whatsapp(Request $request, Item $item)
    {
        $this->authorize('view', $item);
        abort_unless($item->allowsContactFor($request->user()->id), 403, __('interface.ownership_approval_is_required_first'));
        abort_if(blank($item->whatsapp_phone), 404);
        $phone = ltrim($item->whatsapp_phone, '+');
        $message = __('interface.hello_i_am_contacting_you_about_the_item').$item->title."\n".route('items.show', $item);

        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($message))
            ->header('Cache-Control', 'private, no-store');
    }
}
