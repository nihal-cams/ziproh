@extends('layouts.front')

@section('title', 'Careers at ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Explore current opportunities with ZIPROH.')
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-team.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}">
      <h1>{{ $page->hero_title }}</h1>
    </section>

<section class="section pb-4">
      <div class="container">
        <div class="section-head reveal mb-0" style="max-width:780px">
          <h2>{{ $copy['intro_heading'] }}</h2>
          <p>{{ $copy['intro_description'] }}</p>
        </div>
      </div>
    </section>

<section class="careers-list section section--page">
      <div class="container">
        <p class="text-center ff-ui reveal mx-auto p-sub" style="max-width:680px;color:var(--z-muted)">{{ $copy['listing_guidance'] }}</p>
        <div class="career-accordion reveal" id="career-listings" aria-label="Career opportunities">
          @foreach($vacancies as $job)
<details class="career-accordion__item">
            <summary><span class="career-accordion__heading"><strong>{{ $job->title }}</strong><span
                  class="career-ref">{{ $job->reference }}</span></span><span class="career-accordion__icon"
                aria-hidden="true"></span></summary>
            <div class="career-accordion__body">
              <div class="career-details__facts">
                <div><strong>Organisation</strong><span>{{ $job->organisation }}</span></div>
                <div><strong>Location</strong><span>{{ $job->location }}</span></div>
                <div><strong>Employment type</strong><span>{{ $job->employment_type }}</span>
                </div>
                <div><strong>Salary</strong><span>{{ $job->salary }}</span></div>
              </div>
              <section class="career-details__overview">
                <h3>{{ $job->description_heading }}</h3>
                @foreach(explode("\n", $job->description) as $line)<p>{{ $line }}</p>@endforeach
              </section>
              <div class="career-details__columns">
                <section>
                  <h3>{{ $job->responsibilities_heading }}</h3>
                  <ul>@foreach(explode("\n", $job->responsibilities) as $line)<li>{{ $line }}</li>@endforeach</ul>
                </section>
                <section>
                  <h3>{{ $job->qualifications_heading }}</h3>
                  <ul>@foreach(explode("\n", $job->qualifications) as $line)<li>{{ $line }}</li>@endforeach</ul>
                </section>
              </div>
              <div class="career-details__info">
                <h3>{{ $job->information_heading }}</h3>
                <ul>@foreach(explode("\n", $job->additional_information) as $line)<li>{{ $line }}</li>@endforeach</ul>
              </div><a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($job->apply_button_url ?: '/career-application?'.http_build_query(['role' => $job->title])) }}">{{ $job->apply_button }}<span
                  class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></span></a>
            </div>
          </details>
@endforeach
        </div>
        <p class="careers-note">{{ $copy['listing_note'] }}</p>
      </div>
    </section>

    <script>
      (function () {
        var items = Array.prototype.slice.call(document.querySelectorAll(".career-accordion__item"));
        var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
        var DURATION = 380, EASING = "cubic-bezier(.4, 0, .2, 1)";
        function Item(item) {
          var summary = item.querySelector("summary");
          var body = item.querySelector(".career-accordion__body");
          var anim = null;
          function isOpen() { return item.open && !item.classList.contains("is-closing"); }
          function run(from, to, open) {
            if (anim) anim.cancel();
            body.style.overflow = "hidden";
            anim = body.animate({
              height: [from.h + "px", to.h + "px"],
              paddingBottom: [from.p + "px", to.p + "px"],
              borderTopWidth: [from.b + "px", to.b + "px"],
              opacity: [from.o, to.o]
            }, { duration: DURATION, easing: EASING });
            anim.onfinish = function () {
              anim = null;
              body.style.overflow = "";
              item.classList.remove("is-closing");
              item.open = open;
            };
            anim.oncancel = function () { body.style.overflow = ""; };
          }
          function size() {
            var cs = getComputedStyle(body);
            return { h: body.getBoundingClientRect().height, p: parseFloat(cs.paddingBottom), b: parseFloat(cs.borderTopWidth), o: parseFloat(cs.opacity) };
          }
          this.open = function () {
            if (reduce.matches || !body.animate) { item.open = true; return; }
            var from = anim ? size() : { h: 0, p: 0, b: 0, o: 0 };
            if (anim) anim.cancel();
            item.classList.remove("is-closing");
            item.open = true;
            var to = size();
            run(from, { h: to.h, p: to.p, b: to.b, o: 1 }, true);
          };
          this.close = function () {
            if (!item.open) return;
            if (reduce.matches || !body.animate) { item.open = false; return; }
            var from = size();
            if (anim) anim.cancel();
            item.classList.add("is-closing");
            run(from, { h: 0, p: 0, b: 0, o: 0 }, false);
          };
          this.isOpen = isOpen;
          summary.addEventListener("click", function (event) {
            event.preventDefault();
            if (isOpen()) { this.close(); return; }
            items.forEach(function (other) { if (other !== item) other._ctl.close(); });
            this.open();
          }.bind(this));
        }
        items.forEach(function (item) { item._ctl = new Item(item); });
      })();
    </script>
@endsection
