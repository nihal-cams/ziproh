@extends('layouts.front')

@section('title', 'Would your care plan make sense to a carer on their first visit?')
@section('meta_description', 'Try reading a care plan through the eyes of someone new to the service. This simple check can reveal where care plans, risk assessments and visit notes give staff different messages.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Learning from Practice</span></div>
<h2>Would your care plan make sense to a carer on their first visit?</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-care-plan-first-visit.jpg') }}" alt="An older woman shows a family photograph to a care worker who is listening beside her." width="1024" height="504">
<p class="lead">Try reading a care plan through the eyes of someone new to the service. This simple check can reveal where care plans, risk assessments and visit notes give staff different messages.</p>
<p>Imagine a care worker is covering a visit for a colleague. They have a few minutes before knocking on the door. Can they find out how the person likes to be greeted, what support has been agreed and who to call if something has changed? That is a practical test of how well your care records work together.</p>
<h3>Read the three records together</h3>
<p>Start with the current care plan, a relevant risk assessment and the last few visit notes. The plan should explain what matters to the person and how they want support. The risk assessment should make clear what staff need to look out for and what action to take. The visit notes should show what actually happened and whether anything needs to be followed up.</p>
<p>Regulation 9 requires care to meet people’s needs and reflect their preferences. For a manager reviewing records, one way to test this is to ask a care worker to explain how they would use the information on an ordinary visit.</p>
<h3>Take a morning visit as an example</h3>
<p>In this fictional example, Jean’s care plan describes how she likes to get ready for breakfast. Her risk assessment says she has recently felt unsteady when standing. Two visit notes also say she felt dizzy, but there’s no record of what happened after staff noticed the change. The manager needs to see whether the concern was escalated, check what advice or decisions were recorded and make sure staff have up-to-date instructions for the next visit.</p>
<h3>Give the dementia passport a clear purpose</h3>
<p>A dementia passport, such as Alzheimer’s Society’s This is me profile, can help someone new understand what helps the person feel comfortable. Jean’s might explain how she prefers staff to introduce themselves, how she shows she is worried and what usually helps her settle. Involve the person as much as possible, include people they want involved and make agreed information available securely to staff who need it.</p>
<p>Review the profile when preferences or communication needs change. Check the care plan and risk assessment at the same time if the change affects how staff should provide support.</p>
<h3>Try it at your next spot check</h3>
<p>Ask a member of staff to read one set of records and explain the first five minutes of the visit: how would they greet the person, what would they ask and what would they do if they spotted a change? Fix the instructions they couldn’t find, then ask a colleague to try the same exercise.</p>
<h3>Sources and further reading</h3><ul><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-9">CQC guidance on Regulation 9 and person-centred care</a></li><li><a target="_blank" rel="noopener" href="https://www.alzheimers.org.uk/get-support/publications-factsheets/this-is-me">Alzheimer’s Society This is me profile</a></li></ul>
<div class="article-gate"><h3>Want more practical insight?</h3><p class="mb-3">Join ZIPROH Community to access the full insights library, practical resources and sector updates.</p><a class="btn-pill" href="{{ route('contact.community') }}">Join ZIPROH Community to access full insights<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div>
</article></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>Talk to us about where your organisation stands today</h2>
      <p>Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight</p>
      <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Contact ZIPROH<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
