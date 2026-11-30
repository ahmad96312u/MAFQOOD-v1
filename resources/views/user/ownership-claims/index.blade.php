@extends('layouts.app')
@section('title', __('interface.ownership_claims'))
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <header class="site-page-heading"><a href="{{ route('items.show', $item) }}" class="text-brand underline"> {{ __('interface.back_to_report') }} </a><h1> {{ __('interface.ownership_claims') }} </h1><p>{{ $item->title }}</p></header>
    @if($errors->any())<div class="profile-error-summary" role="alert">{{ $errors->first() }}</div>@endif
    <div class="ownership-owner-note"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><p> {{ __('interface.compare_the_answer_with_what_you_know_about') }} </p></div>
    <div class="ownership-claims-list">
        @forelse($claims as $claim)
            <article class="site-surface ownership-claim-card">
                <header><div><h2>{{ $claim->user->name }}</h2><time datetime="{{ $claim->created_at->toIso8601String() }}">{{ $claim->created_at->diffForHumans() }}</time></div><span class="ownership-badge">{{ ['pending' => __('interface.pending_review'), 'approved' => __('interface.accepted'), 'rejected' => __('interface.rejected')][$claim->status] ?? $claim->status }}</span></header>
                <h3> {{ __('interface.verification_question_when_the_claim_was_submitted') }} </h3><p class="ownership-question">{{ $claim->question }}</p>
                <h3> {{ __('interface.answer') }} </h3><p class="ownership-answer">{{ $claim->answer }}</p>
                @if($claim->status === 'pending' && $claim->question === $item->verification_question && $item->type === 'found')
                    <form method="POST" action="{{ route('ownership-claims.decide', $claim) }}" class="ownership-review-form">
                        @csrf @method('PATCH')
                        <x-form.field name="decision_note" :id="'decision-note-'.$claim->id" label="{{ __('interface.note_for_the_claimant_optional') }}" maxlength="500" />
                        <div><button type="submit" name="decision" value="approve" class="report-wizard-primary"> {{ __('interface.approve_and_unlock_contact') }} </button><button type="submit" name="decision" value="reject" class="ownership-reject"> {{ __('interface.reject_answer') }} </button></div>
                    </form>
                @elseif($claim->question !== $item->verification_question)
                    <p class="ownership-status"> {{ __('interface.this_claim_answers_an_earlier_question_a_new') }} </p>
                @elseif($claim->decision_note)
                    <p class="ownership-status">{{ __('interface.your_note', ['note' => $claim->decision_note]) }}</p>
                @endif
            </article>
        @empty
            <div class="site-surface ownership-claim-card"><h2> {{ __('interface.no_claims_yet') }} </h2><p> {{ __('interface.when_someone_answers_the_verification_question_their_claim') }} </p></div>
        @endforelse
    </div>
    <div class="mt-5">{{ $claims->links() }}</div>
</div>
@endsection
