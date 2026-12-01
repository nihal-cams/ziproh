@extends('layouts.front')

@section('title', 'Can AI help write care notes? What care managers need to check first')
@section('meta_description', 'AI can turn rough observations into fluent sentences. Before using it for care notes, decide what staff will check, where the information will go and who will approve the final record.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Digital Transformation</span></div>
<h2>Can AI help write care notes? What care managers need to check first</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-ai-care-notes.jpg') }}" alt="A care manager and a colleague review a computer screen together in a care service office." width="1024" height="504">
<p class="lead">AI can turn rough observations into fluent sentences. Before using it for care notes, decide what staff will check, where the information will go and who will approve the final record.</p>
<p>Imagine a care worker records that someone left most of their lunch and said they felt tired. A tool rewrites it as “poor appetite and lethargy”. The wording has changed the meaning and may affect how the next worker responds. Before trialling AI for care notes, decide how staff will catch that kind of change and who will approve the final entry.</p>
<h3>Define what the tool is allowed to do</h3>
<p>Start with one narrow use, such as tidying the wording of fictional examples. Ask whether the tool keeps the facts, preserves the person’s own words where they matter and leaves uncertainty visible. Test whether it invents details or silently removes information that someone on the next shift would need.</p>
<p>CQC’s published position on AI emphasises safe and reliable use, security, transparency and accountability. Providers remain responsible for the quality of care and for how records are made and used.</p>
<h3>Know where the information goes</h3>
<p>Before using any real care information, work with your data protection lead to understand what the supplier receives, where it is stored, who can access it, whether it may be reused and how long it is retained. Establish the lawful basis and the condition for using health information, and assess whether a data protection impact assessment is required before processing. Keep real care information in approved systems and out of public chatbots or personal accounts.</p>
<p>Inform people appropriately about how their information will be used. Check the arrangements for deletion, access and correction before deciding whether the tool is suitable.</p>
<h3>Give the final record a named owner</h3>
<p>Require a member of staff with direct knowledge of the visit, or access to the source record and authority to verify it, to check the entry before it is saved. Make sure they can confirm what was observed, what the person said, what action was taken and what remains uncertain. Agree how to report and correct errors so there is a clear record of any changes.</p>
<h3>Set a test the team can repeat</h3>
<p>Try a small set of fictional notes covering an ordinary visit, a change in someone’s condition and a disagreement about what happened. Compare each result with the original. Track omissions, added details and changes in meaning alongside any time saved. Use the results to decide whether the tool is ready for a governed trial.</p>
<h3>Sources and further reading</h3><ul><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/about-us/transparency/artificial-intelligence-health-social-care-cqcs-role-expectations-plans">CQC position on artificial intelligence in health and social care</a></li><li><a target="_blank" rel="noopener" href="https://ico.org.uk/for-organisations/uk-gdpr-guidance-and-resources/artificial-intelligence/">ICO guidance on artificial intelligence and data protection</a></li><li><a target="_blank" rel="noopener" href="https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17">CQC guidance on Regulation 17 and good governance</a></li></ul>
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
