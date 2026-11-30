<section class="ownership-gate" aria-labelledby="ownership-question-heading">
    <span class="ownership-gate-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
    <h3 id="ownership-question-heading"> {{ __('interface.is_this_your_item') }} </h3>
    <p> {{ __('interface.answer_the_report_authors_question_messages_and_whatsapp') }} </p>
    @if(blank($item->verification_question))
        <p class="ownership-status"> {{ __('interface.the_report_author_has_not_added_a_verification') }} </p>
    @else
        <blockquote class="ownership-question">{{ $item->verification_question }}</blockquote>
        @if($ownershipClaim && $ownershipClaim->question === $item->verification_question)
            <div class="ownership-status" role="status">
                <strong>{{ $ownershipClaim->status === 'pending' ? __('interface.your_claim_is_awaiting_review') : __('interface.the_answer_was_not_approved') }}</strong>
                @if($ownershipClaim->decision_note)<p>{{ $ownershipClaim->decision_note }}</p>@endif
            </div>
            <details class="ownership-my-answer"><summary> {{ __('interface.view_my_previous_answer') }} </summary><p>{{ $ownershipClaim->answer }}</p></details>
        @elseif($ownershipClaim)
            <p class="ownership-status"> {{ __('interface.the_verification_question_changed_submit_a_new_answer') }} </p>
        @endif
        @if(!$ownershipClaim || $ownershipClaim->status === 'rejected' || $ownershipClaim->question !== $item->verification_question)
            @if($item->status === 'active')
                <form method="POST" action="{{ route('ownership-claims.store', $item) }}" class="ownership-answer-form">
                    @csrf
                    <x-form.field name="answer" label="{{ __('interface.your_answer_to_the_report_author') }}" type="textarea" rows="4" minlength="2" maxlength="1500" hint="{{ __('interface.your_answer_is_private_and_cannot_be_seen') }}" required />
                    <button type="submit" class="report-wizard-primary"> {{ __('interface.submit_ownership_answer') }} </button>
                </form>
            @else
                <p class="ownership-status"> {{ __('interface.this_report_is_not_currently_accepting_new_claims') }} </p>
            @endif
        @endif
    @endif
</section>
