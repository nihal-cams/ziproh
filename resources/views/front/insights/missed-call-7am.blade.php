@extends('layouts.front')

@section('title', 'A missed call at 7 a.m.: Who notices, who acts and what gets recorded?')
@section('meta_description', 'A missed homecare visit tests the whole service. Follow a fictional early-morning call and see what managers can learn from how it was picked up, covered and reviewed.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Governance</span></div>
<h2>A missed call at 7 a.m.: Who notices, who acts and what gets recorded?</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-missed-call-7am.jpg') }}" alt="A homecare worker approaches a brick terraced house in the early morning." width="1024" height="504">
<p class="lead">A missed homecare visit tests the whole service. Follow a fictional early-morning call and see what managers can learn from how it was picked up, covered and reviewed.</p>
<p>It’s just after 7 a.m. and the system shows no check-in for Mr Patel’s first visit of the day. He lives alone and relies on support to get up safely. The person on call has to find out whether the worker is delayed, whether Mr Patel is safe and how quickly cover can reach him. This fictional example shows what a back-up plan needs to make clear.</p>
<h3>Make the first decision easy</h3>
<p>Who checks an alert before the office opens? Who contacts the worker and the person receiving care? Which arrangements apply if there is no answer? The on-call lead should be able to find these details quickly, including the individual’s agreed back-up plan and how to escalate if they are concerned for the person’s welfare.</p>
<p>NICE homecare guidance for older people recommends putting in place a back-up plan for missed or late visits. It also recommends making clear in each person’s risk assessment what should happen if a visit is missed. The response should reflect the person’s circumstances and what the visit is needed for.</p>
<h3>Record the response while it is happening</h3>
<p>For Mr Patel, a useful record would show when the alert was seen, who tried to reach him and the care worker, what was known about his welfare, who arranged cover and when the replacement worker arrived. It would also note who was informed and any further action. Once cover is arranged, the manager still needs confirmation that the visit took place and the person’s immediate needs were met.</p>
<h3>Check the pattern across a week of visits</h3>
<p>One missed check-in might turn out to be a recording problem. Three alerts on the same early shift could point to a gap in cover, an unrealistic journey time or a handover problem. Compare the rota with actual arrival records, the on-call log and what people receiving care say. Include late visits and resolved alerts so you can see where staff regularly have to intervene.</p>
<p>Where appropriate, review the incident under your safeguarding, reporting and notification procedures. The outcome for the person and the circumstances of the incident should inform that decision.</p>
<h3>Run a short test with the on-call team</h3>
<p>Choose a visit that would be difficult to cover at short notice. Ask the on-call worker to find the back-up plan and talk through who they would contact first and how they would confirm cover. If the information is hard to find at a desk during the day, fix it before someone needs it at 7 a.m.</p>
<h3>Sources and further reading</h3><ul><li><a target="_blank" rel="noopener" href="https://www.nice.org.uk/guidance/ng21/chapter/Recommendations">NICE homecare recommendations including missed and late visits</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17">CQC guidance on Regulation 17 and good governance</a></li></ul>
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
