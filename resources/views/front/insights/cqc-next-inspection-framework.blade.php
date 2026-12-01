@extends('layouts.front')

@section('title', 'CQC’s next inspection framework: What should adult social care providers do now?')
@section('meta_description', 'CQC has been testing a new way to assess adult social care. Here’s what it has published so far and what registered managers can review in their own services today.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Quality &amp; Regulation</span></div>
<h2>CQC’s next inspection framework: What should adult social care providers do now?</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-cqc-next-inspection-framework.jpg') }}" alt="Two adult social care managers review a folder together in a care service office." width="1024" height="458">
<p class="lead">CQC has been testing a new way to assess adult social care. Here’s what it has published so far and what registered managers can review in their own services today.</p>
<p>If you manage an adult social care service, you may be wondering whether to change how you prepare for your next CQC assessment. The most useful work now is to see whether your existing records tell a clear story about the care people receive, how your team spots problems and what changes as a result.</p>
<h3>What CQC has published</h3>
<p>Under its Better regulation, better care programme, CQC published a draft assessment framework specifically for adult social care. The draft keeps the five key questions: safe, effective, caring, responsive and well-led. CQC also proposed supporting key lines of enquiry and descriptions of what care looks like at each rating level.</p>
<p>CQC scheduled pilots from June to October 2026, with evaluation planned for November. The pilots ran alongside routine inspections. As of 24 November 2026, CQC’s published provider guidance still describes assessment against quality statements. Keep using the current guidance and check CQC’s updates before changing your audit tools or inspection preparation.</p>
<h3>Start with three records about one person</h3>
<p>Choose someone whose needs have changed recently. Read their latest care plan, the risk assessment that relates to the change and the visit notes or daily records from the following week. Can you tell when the change was spotted, who made a decision and what staff did differently?</p>
<p>For example, if someone has fallen and now needs a different level of support with transfers, the updated instructions should be easy for staff to find. The records should also show how staff were briefed and whether the new arrangements worked for the person.</p>
<h3>Ask staff and people receiving care what changed</h3>
<p>Ask a member of staff to explain what they would do on the next visit or shift. Then ask the person receiving care, or someone they want involved, how the change has affected them. If their accounts differ from the paperwork, follow up. That difference gives you a specific issue to explore at supervision or in your next quality meeting.</p>
<h3>Make the next audit count</h3>
<p>Pick one finding from your sample. Give it an owner, set a date for checking progress and agree what evidence would show the change is working. At the next review, look at a fresh example. You’ll have something concrete to talk about when someone asks how you improve care.</p>
<h3>Sources and further reading</h3><ul><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/about-us/how-we-involve-you/consultations/give-your-views-draft-sector-specific-assessment-frameworks">CQC draft sector-specific assessment frameworks</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/about-us/how-we-involve-you/consultations/initial-response-public-consultation-better-regulation-better-care">CQC consultation response and proposed changes</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/about-us/improving-how-we-work/0626-update">CQC pilot and evaluation plans</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/guidance-regulation/providers/assessment/assessing-quality-and-performance">CQC provider guidance on assessing quality and performance</a></li></ul>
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
