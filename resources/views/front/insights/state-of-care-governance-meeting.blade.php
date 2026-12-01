@extends('layouts.front')

@section('title', 'What CQC’s State of Care report means for your next governance meeting')
@section('meta_description', 'CQC’s latest State of Care report raises questions about leadership in care homes. Use its findings to sharpen the questions you ask at your next quality meeting.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Governance</span></div>
<h2>What CQC’s State of Care report means for your next governance meeting</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-state-of-care-governance-meeting.jpg') }}" alt="Care service leaders discuss quality findings around a table in a care home office." width="1024" height="504">
<p class="lead">CQC’s latest State of Care report raises questions about leadership in care homes. Use its findings to sharpen the questions you ask at your next quality meeting.</p>
<p>At your next governance meeting, pick one issue that has come up more than once and ask what has improved for the people affected. It could be repeated complaints about rushed mornings or delays in updating care plans after a hospital discharge. The answer tells you whether your action plan is making a difference.</p>
<h3>What the report found</h3>
<p>CQC’s State of Care 2025/26 report, published in October 2026, found that around a third of the care homes it assessed were rated either Requires Improvement or Inadequate for Well-led. CQC highlighted governance, accountability and clarity about who is responsible for what.</p>
<p>The figures describe the care homes CQC assessed. Homecare and supported living leaders can still use the same questions to test their own oversight. Start with an issue your service has already identified, so the discussion leads to a decision you can follow up.</p>
<h3>Who is responsible for making the change</h3>
<p>Give the issue to someone with the authority to act. If the problem is late care plan reviews after discharge, agree who receives the discharge information, who updates the plan and who checks staff have seen it. Decide who takes over when the usual lead is away.</p>
<h3>How will we know the action worked</h3>
<p>Suppose an audit found staff were still using old instructions after people came home from hospital. At the next meeting, bring a small sample of recent discharges. Compare the time the discharge information arrived, the time the plan was updated and the first visit record. Ask whether the person received the support they expected. That will tell you more than the date the action was marked complete.</p>
<h3>Which issues need to come back to the next meeting</h3>
<p>Keep an issue open when there’s too little evidence to judge the result or when the same problem continues. Agree a follow-up date and what to review. Under Regulation 17, providers need systems that monitor and improve quality and safety, manage risk and act on feedback. A clear decision and a later check give you a record of how those systems are working.</p>
<p>Try ending the meeting with one question: if someone receiving care asked what had changed, what would we tell them?</p>
<h3>Sources and further reading</h3><ul><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/publications/major-report/state-care/2025-2026/asc">CQC State of Care 2025/26 adult social care findings</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17">CQC guidance on Regulation 17 and good governance</a></li></ul>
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
