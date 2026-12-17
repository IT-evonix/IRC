@extends('app')

@section('content')
  <!-- ============ HERO BANNER (Figma: 1440x540 image) ============ -->
  <section class="banner" id="home">
    <img src="{{ asset('assets/assets/hero-banner.webp') }}" alt="International Relations Conference 2027 — Global Order, Technology, and Security — 8-9 January 2027, Symbiosis International (Deemed University), Hinjewadi Campus, Pune">
  </section>

  <!-- ============ COUNTDOWN (Figma: right-aligned 400x113, boxes 85x81 r8) ============ -->
  <div class="countdown-row">
    <div class="countdown" id="countdown">
      <div class="cd-box"><span class="cd-num" id="cdDays">00</span><span class="cd-label">Days</span></div>
      <div class="cd-box"><span class="cd-num" id="cdHours">00</span><span class="cd-label">Hours</span></div>
      <div class="cd-box"><span class="cd-num" id="cdMins">00</span><span class="cd-label">Minutes</span></div>
      <div class="cd-box"><span class="cd-num" id="cdSecs">00</span><span class="cd-label">Seconds</span></div>
    </div>
  </div>

  <!-- ============ ABOUT (Figma: y789, content 1280, text col 628) ============ -->
  <section class="about" id="overview">
    <div class="container about-inner">
      <div class="about-text">
        <span class="about-label">OVERVIEW</span>
        <h1 class="about-title">Global Order, Technology, and Security</h1>
        <p class="about-desc">
          The 2027 International Relations Conference titled "Global Order, Technology, and Security"
          is a continuation of the deliberations that commenced in the previous edition, "India at the
          Epicentre: Strategic Responses to Global Turbulence: Navigating Conflicts, Competition, and
          Diplomatic Challenges," held in November 2025. Against the backdrop of rapid advancements in
          artificial intelligence, cyber, space, and other emerging technologies that are fundamentally
          altering global power dynamics, sovereignty, and patterns of competition, this edition will
          examine the implications of technological transformation for the contemporary global order,
          traditional and non-traditional security, and the governance frameworks needed to ensure a
          stable and equitable international system.
        </p>
        <a href="{{ asset('assets/pdf/IRC-2027-Brochure.pdf') }}" class="btn-red" target="_blank">Download Brochure</a>
      </div>
      <div class="about-images">
        <img class="ai ai-1" src="{{ asset('assets/overview-1.webp') }}" alt="Cyber security concept">
        <img class="ai ai-2" src="{{ asset('assets/overview-2.webp') }}" alt="Global diplomacy, AI and security">
        <img class="ai ai-3" src="{{ asset('assets/overview-3.webp') }}" alt="International flags">
      </div>
    </div>
  </section>

  <!-- ============ SCHEDULE (Figma: y1366, 1440x819, panel 893x520 r16) ============ -->
  <section class="schedule" id="schedules">
    <span class="sch-label">Schedules</span>
    <h2 class="sch-title">Explore the Conference Agenda</h2>

    <div class="day-tabs">
      <button class="day-tab tab-1 active" data-day="day1">
        <strong>DAY 01</strong>
        <span class="tab-sub">Global Affairs &amp; Changing Power</span>
        <span class="tab-date">8 January 2027 (Friday)</span>
      </button>
      <button class="day-tab tab-2" data-day="day2">
        <strong>DAY 02</strong>
        <span class="tab-sub">Security, Governance &amp; the Future</span>
        <span class="tab-date">9 January 2027 (Saturday)</span>
      </button>
    </div>

    <div class="sch-panel active" id="day1">
      <div class="sch-row">
        <div class="sch-time">11:00 AM&ndash;12:00 PM</div>
        <div class="sch-desc">Inaugural Ceremony &amp; Keynote Address</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">12:00 PM&ndash;01:15 PM</div>
        <div class="sch-desc"><strong>Session I</strong>Spotlight Conversation/Insight Exchange Global Affairs, Security and the Technology Revolution</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">01:15 PM&ndash;02:15 PM</div>
        <div class="sch-desc">LUNCH BREAK</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">02:15 PM&ndash;03:30 PM</div>
        <div class="sch-desc"><strong>Session II</strong>Technology and the New Geopolitics of Power</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">03:30 PM &ndash; 03:45 PM</div>
        <div class="sch-desc">TEA/COFFEE BREAK</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">03:45 PM&ndash;05:00 PM</div>
        <div class="sch-desc"><strong>Session III</strong>The Future of Global Order: Strategic Competition, Alliances and the New Rules of Power</div>
      </div>
    </div>

    <div class="sch-panel" id="day2">
      <div class="sch-row">
        <div class="sch-time">10:00 AM–11:15 AM</div>
        <div class="sch-desc"><strong>Session IV</strong>The New Security Landscape: Emerging Threats and Strategic Risks</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">11:15 AM–12:30 PM</div>
        <div class="sch-desc"><strong>Session V</strong>Governing in the Age of AI: Power, Regulation and Accountability</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">12:30 PM–01:30 PM</div>
        <div class="sch-desc">LUNCH BREAK</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">01:30PM–02:45 PM</div>
        <div class="sch-desc"><strong>Session VI</strong>Resilient Societies: Technology, Trust and the Future of Democracy</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">02:45 PM–04:00 PM</div>
        <div class="sch-desc"><strong>Session VII</strong>Building the Future: Global Cooperation, Institutions and a New Security Architecture</div>
      </div>
      <div class="sch-row">
        <div class="sch-time">04:00 PM–04:30 PM</div>
        <div class="sch-desc">WRAP UP & CLOSING REMARKS</div>
      </div>
    </div>
  </section>

  <!-- ============ SPEAKERS (Figma: y2285, cards 302x302 r8, gap 24) ============ -->
  <section class="speakers" id="speakers">
    <span class="sp-label">Speakers</span>
    <h2 class="sp-title">The Minds Behind the Ideas</h2>
    <div class="container sp-grid">
      <div class="sp-card"><img src="{{ asset('assets/assets/Munish-Sharma.webp') }}" alt="Jack Williams"><h3>Dr. Munish Sharma</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Rajiv-Kumar.webp') }}" alt="Rose Shipp"><h3>Dr. Rajiv Kumar Narang</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Antara-Vats.webp') }}" alt="Sophie Lane"><h3>Ms. Antara Vats</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Tejas-Bharadwaj.webp') }}" alt="Evan Stone"><h3>Mr. Tejas Bharadwaj</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Manjeev-Singh.webp') }}" alt="Jack Williams"><h3>Dr. Manjeev Singh Puri</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Dhanasree-Jayaram.webp') }}" alt="Rose Shipp"><h3>Dr. Dhanasree Jayaram</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Maya-Sherman.webp') }}" alt="Ms. Maya Sherman"><h3>Ms. Maya Sherman</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Atul-Mishra.webp') }}" alt="Dr. Atul Mishra"><h3>Dr. Atul Mishra</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Shruti-Mittal.webp') }}" alt="Ms. Shruti Mittal"><h3>Ms. Shruti Mittal</h3></div>
      <div class="sp-card"><img src="{{ asset('assets/assets/Ajey-Lele.webp') }}" alt="Dr. Ajey Lele"><h3>Dr. Ajey Lele</h3></div>

      <!-- <div class="sp-card"><img src="{{ asset('assets/speaker-3.png') }}" alt="Sophie Lane"><h3>Sophie Lane</h3><p>Founder &amp; CEO</p></div> -->
      <!-- <div class="sp-card"><img src="{{ asset('assets/speaker-4.png') }}" alt="Evan Stone"><h3>Evan Stone</h3><p>Founder &amp; CEO</p></div> -->
    </div>
  </section>
@endsection
