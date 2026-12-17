@extends('app')

@section('title', 'Speakers | International Relations Conference 2027')

@section('content')
  <!-- ============ INNER PAGE HERO (compact, 300px vs. 540px home banner) ============ -->
  <section class="page-hero" id="speakers">
    <div class="ph-glow" aria-hidden="true"></div>
    <div class="ph-icon" aria-hidden="true"><i class="fa-solid fa-globe"></i></div>

    <div class="container ph-inner">
      <nav class="ph-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="ph-sep"><i class="fa-solid fa-angle-right"></i></span>
        <span aria-current="page">Speakers</span>
      </nav>

      <h1 class="ph-title">Our Speakers</h1>
      <p class="ph-desc">
        Scholars, diplomats and tech leaders exploring how AI, cyber and space are reshaping global power and governance.
      </p>

      <ul class="ph-meta">
        <li><i class="fa-solid fa-calendar-days"></i> 8&ndash;9 January 2027</li>
        <!--<li><i class="fa-solid fa-microphone-lines"></i> 06 Speakers</li>-->
      </ul>
    </div>

    <span class="ph-accent" aria-hidden="true"></span>
  </section>

  <!-- ============ SPEAKERS GRID ============ -->
  <!-- Every bio is wrapped in .inner_speaker_bio; script.js measures it and
       only reveals the "Read more" toggle where the text overflows. -->
  <section class="speakers speakers-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="inner_speaker_mainbox">
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Munish-Sharma.webp') }}" alt="Dr. Munish Sharma" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Dr. Munish Sharma</div>
                <div class="inner_speaker_designation">Former Senior Advisor for Cyber and Critical Technology, Department of Foreign Affairs and Trade (DFAT), Australian High Commission, New Delhi</div>
                <div class="inner_speaker_bio" id="speaker-bio-1">
                  <p>Dr. Munish is an independent researcher and a non-resident Senior Fellow with the Australia-based Social Cyber Institute. He is interested in the intersection of technology and geopolitics. He was Senior Adviser for Cyber and Critical Technology at the Australian High Commission in New Delhi, where he helped implement the Australia–India Cyber and Critical Technology Partnership. Munish was part of the founding cohort of fellows at the Ministry of External Affairs’ New, Emerging and Strategic Technologies (NEST) Division. He has also held research roles at the Manohar Parrikar Institute for Defence Studies and Analyses. Dr. Munish holds a PhD in International Relations, is the author of Building China into a Cyber Superpower (Routledge, 2024), and has published extensively on cybersecurity, critical infrastructure, and emerging technologies.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-1" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Rajiv-Kumar.webp') }}" alt="Group Captain (Dr.) Rajiv Kumar Narang" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Group Captain (Dr.) Rajiv Kumar Narang</div>
                <div class="inner_speaker_designation">Vayu Sena Medal (Retd.) is Senior Fellow at the Manohar Parrikar Institute for Defence Studies and Analysis (MP-IDSA)</div>
                <div class="inner_speaker_bio" id="speaker-bio-2">
                  <p>Group Captain (Dr.) Rajiv Kumar Narang, Vayu Sena Medal (Retd.) is Senior Fellow at the Manohar Parrikar Institute for Defence Studies and Analysis (MP-IDSA). He is former Indian Air Force (IAF) helicopter pilot, qualified Flight Safety and Accident Investigator, Centre Seat Qualified Instructor on Chetak/ Cheetah helicopters and holder of Commercial Helicopter Pilot License (CHPL). He is an alumnus of the 57 Defence Services Staff College, Wellington, India, M Sc. in Defence & Strategic Studies and PhD in International Relations. He was awarded Vayu Sena Medal for meritorious service in 2000.</p>
                  <p>He has authored a book titled “India’s Quest for UAVs and Challenges” and research papers on aviation, drones, counter-drone systems, Make in India and Self-Reliance. He worked as Research/ Senior Fellow at the Centre for Air Power Studies (CAPS) between 2014 & 2019 and Director, Strategic Initiatives at Drone Federation of India between July 2021 to February 2023. He was a member of Drone Working Sub Group, Department of Industry and Internal Trade (DPIIT), Ministry of Commerce and Industry in 2020-21 and High-Power Steering Committee (HPSC) of Innovation for Defence Excellence (iDEX) in 2021 & 2022. He authored the HQ IDS-SIDM report titled “A Roadmap for India Becoming Atmanirbhar in Counter Drone Technologies/ Systems” in 2022.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-2" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Antara-Vats.webp') }}" alt="Ms. Antara Vats" class="img-fluid" width="406" height="406" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Ms. Antara Vats</div>
                <div class="inner_speaker_designation">Senior Technology Project Associate, Wadhwani AI</div>
                <div class="inner_speaker_bio" id="speaker-bio-3">
                  <p>A public policy professional by training, Antara works at the intersection of AI governance and public-sector innovation. As Project Lead for Wadhwani AI’s engagement with the IndiaAI Mission, she leads national AI innovation initiatives, supports public-sector AI deployments, and contributes to AI policy design and programme implementation across healthcare, agriculture, education and governance. Previously, at the Observer Research Foundation, she published research on emerging technology governance and curated high-level policy engagements, including the Raisina Dialogue. Recognised among the 100 Brilliant Women in AI Ethics in 2021, she contributes to advancing India’s role in global AI governance through Track 1.5 and Track 2 dialogues.</p>
                  <p>Antara has also volunteered her time and expertise with AI Policy Exchange, steering the platform’s strategic direction and editorial vision to make critical conversations shaping AI’s future more accessible, informed, and inclusive.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-3" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Tejas-Bharadwaj.webp') }}" alt="Mr. Tejas Bharadwaj" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Mr. Tejas Bharadwaj</div>
                <div class="inner_speaker_designation">Senior Research Analyst, Technology and Society Program at Carnegie India.</div>
                <div class="inner_speaker_bio" id="speaker-bio-4">
                  <p>Mr. Tejas Bharadwaj is a senior research analyst with the Technology and Society Program at Carnegie India. He works on space law and policy, tracking developments in India’s space sector as well as global issues related to space security and sustainability. He also works on AI in the military domain, including Lethal Autonomous Weapon Systems (LAWS), defense tech partnerships and cybersecurity policies.</p>
                  <p>Tejas is part of the team that convenes Carnegie India’s annual flagship event, the “Global Technology Summit” co-organized with the Ministry of External Affairs, Government of India.</p>
                  <p>Earlier, he was a prospective member of the International Institute of Space Law (IISL) from 2023 to 2025 and served on its working group on “light pollution of the night sky from the space law perspective” from 2021 to 2023. He has contributed to the United Nations Office for Outer Space Affairs, the International Astronomical Union, and the European Southern Observatory’s Dark and Quiet Skies for Science and Society Working Group in 2021. In 2020, IISL awarded him “The Prof. Dr I.H.Ph. Diederiks-Verschoor Award” for his paper “Protecting the Dark Skies of the Earth from Satellite Constellations under International Space Law.” He co-led SGAC Space Law and Policy Project Group's “Space Sustainability team” from 2020 to 2023, authoring the report on “National Implementation of U.N. Long-Term Sustainability in space (LTS) Guidelines”. He has also participated in international conferences such as the International Astronautical Congress and has also conducted sessions on space policies at various institutions.</p>
                  <p>Tejas is an alumnus of the School of Law, University of Petroleum and Energy Studies, Dehradun.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-4" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Manjeev-Singh.webp') }}" alt="Amb. (Retd.) Dr. Manjeev Singh Puri" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Amb. (Retd.) Dr. Manjeev Singh Puri</div>
                <div class="inner_speaker_designation">Distinguished Fellow at TERI and an Adjunct Distinguished Fellow at the Institute of Global Relations (Gateway House), Mumbai.</div>
                <div class="inner_speaker_bio" id="speaker-bio-5">
                  <p>Amb. (Retd.) Dr. Manjeev Singh Puri is a former Indian diplomat who has served as Ambassador to the European Union (EU) and to Nepal. He also served as India’s Ambassador to Belgium and Luxembourg. He has also served as India’s Ambassador & Deputy Permanent Representative to the UN, served twice in Germany, and held diplomatic assignments in Thailand, Venezuela, South Africa, and Oman. He also coordinated the Festival of India in Germany in 1993.</p>
                  <p>His 38-year diplomatic career, including senior ambassadorial roles and service in New Delhi, has given him a unique opportunity to understand and practice international relations at the highest level. His special areas of expertise are multilateralism and the United Nations (UN) system, with climate change and sustainable development as major areas of focus. He was India’s lead negotiator in these areas for years, including at UNFCCC conferences and the Rio+20 conference on Sustainable Development.</p>
                  <p>He is presently a Distinguished Fellow at TERI and an Adjunct Distinguished Fellow at the Institute of Global Relations (Gateway House), Mumbai.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-5" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Dhanasree-Jayaram.webp') }}" alt="Dr. Dhanasree Jayaram" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Dr. Dhanasree Jayaram</div>
                <div class="inner_speaker_designation">Associate Professor, Manipal University, MAHE</div>
                <div class="inner_speaker_bio" id="speaker-bio-6">
                  <p>Dr. Dhanasree Jayaram is an Associate Professor, Department of Geopolitics and International Relations, Manipal Institute of Social Sciences, Humanities and Arts, and Co-coordinator, Centre for Climate Studies, Manipal Academy of Higher Education (MAHE), India. She is also a member of the Scientific Steering Committee, Earth System Governance Project; Member, Climate Security Expert Network; Research Fellow, Centre for Public Policy Research; Visiting Fellow, Institute of Peace and Conflict Studies; and Associate, Network for Education and Research on Peace and Sustainability (Hiroshima University). Her research areas include environmental security; climate diplomacy; environmental geopolitics in Southern Asia, the Indo-Pacific, and polar regions; gender and climate governance; and the geopolitical/security implications of solar geoengineering.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-6" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Maya-Sherman.webp') }}" alt="Ms. Maya Sherman" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Ms. Maya Sherman</div>
                <div class="inner_speaker_designation">Senior AI Advisor and Researcher, GPAI-OCED</div>
                <div class="inner_speaker_bio" id="speaker-bio-7">
                  <p>Ms. Maya Sherman is an AI policy researcher and tech diplomacy professional with over a decade of experience across AI diplomacy, international cooperation, and tech governance. She currently serves as Senior Advisor for Government Affairs at GovernAI and as an AI Expert and Project Co-Lead with the Global Partnership on AI (GPAI), an OECD-hosted initiative, where she contributes to the Future of Work Committee.</p>
                  <p>Previously, she served as Innovation Attaché at the Embassy of Israel in India, leading bilateral technology and innovation initiatives and fostering collaboration between Israeli and Indian stakeholders across AI, deep tech, and emerging technologies.</p>
                  <p>She serves on the boards of the Israeli Association for Ethics in AI and AIOLIA, and contributes to several responsible AI advisory initiatives. Her academic and research contributions include publications with international academic publishers, including Oxford University Press, Routledge, and SUNY Press, addressing AI ethics, digital governance, privacy, and AI's societal impact.</p>
                  <p>She holds an MSc in the Social Science of the Internet from the University of Oxford’s Oxford Internet Institute, where she was a Weidenfeld-Hoffmann Leadership Scholar. Her research examined intercultural digital ethics and the governance of mass surveillance.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-7" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Atul-Mishra.webp') }}" alt="Dr. Atul Mishra" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Dr. Atul Mishra</div>
                <div class="inner_speaker_designation">Professor and Head of Department, School of Humanities and Social Sciences, Shiv Nadar University</div>
                <div class="inner_speaker_bio" id="speaker-bio-8">
                  <p>Dr. Atul Mishra, is Professor of International Relations and Head of the Department of International Relations and Governance Studies at Shiv Nadar Institution of Eminence, Delhi-NCR, India. His areas of interest include Indian foreign policy, modern Indian international thought, the historical international relations of South Asia, and contemporary geopolitics. His papers have appeared in Global Studies Quarterly, International Affairs, India Review, Economic and Political Weekly, Studies in Indian Politics, and International Studies. He is the author of The Sovereign Lives of India and Pakistan: Post-Partition Statehood in South Asia (New Delhi: Oxford University Press, 2021) and co-author, with Rajesh Rajagopalan, of Nuclear South Asia: Keywords and Concepts (Abingdon, Oxon and New Delhi: Routledge, 2014). He lectures regularly at the Sushma Swaraj Institute of Foreign Service, New Delhi. He was a columnist for Hindustan Times and now contributes to The Hindu and India’s World.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-8" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Shruti-Mittal.webp') }}" alt="Ms. Shruti Mittal" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Ms. Shruti Mittal</div>
                <div class="inner_speaker_designation">Research Analyst with the Technology and Society Program, Carnegie</div>
                <div class="inner_speaker_bio" id="speaker-bio-9">
                  <p>Ms. Shruti Mittal is a Research Analyst with the Technology and Society Program at Carnegie India. Her work focuses on semiconductor industrial policy, AI governance, and strategic technology partnerships. She has previously published with the Indian Express, Hindu, and Strategist. Before joining Carnegie India, she worked at Evam Law and Policy, where she led its Digital Republic initiative. Shruti holds an LL.M. from O.P. Jindal Global University.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-9" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Ajey-Lele.webp') }}" alt="Dr. Ajey Lele" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Dr. Ajey Lele</div>
                <div class="inner_speaker_designation">Deputy Director General of the Manohar Parrikar Institute for Defence Studies and Analyses (MP-IDSA), New Delhi</div>
                <div class="inner_speaker_bio" id="speaker-bio-10">
                  <p>Dr. Ajey Lele currently serves as Deputy Director General at the Manohar Parrikar Institute for Defence Studies and Analyses (MP-IDSA), New Delhi. He began his professional career as an officer in the Indian Air Force (IAF) but took premature retirement to pursue academia. He holds the rank of Group Captain. He has done his Masters in Physics (Pune University), MSc and MPhil in Defence Studies (Madras University), and PhD in International Relations from JNU, New Delhi. His areas of research include strategic technologies, space security, and Weapons of Mass Destruction (WMD). He has published widely in these fields.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-10" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Jaimini-Bhagwati.webp') }}" alt="Amb. (Retd.) Dr. Jaimini Bhagwati" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Amb. (Retd.) Dr. Jaimini Bhagwati</div>
                <div class="inner_speaker_designation">Former high commissioner to the UK and Ambassador to the European Union, Belgium and Luxembourg</div>
                <div class="inner_speaker_bio" id="speaker-bio-11">
                  <p>Amb. (Retd.) Dr Jaimini Bhagwati was appointed India’s High Commissioner to the United Kingdom in 2011 and, before that, served as India’s ambassador to the European Union, Belgium, and Luxembourg. Bhagwati has served in Capital Markets &amp; Pension Reforms in the Ministry of Finance in Delhi and, for over a decade, in the World Bank Treasury in Washington, DC, where his responsibilities included issuing World Bank bonds and computation and pricing, including execution of derivatives transactions.</p>
                  <p>Bhagwati holds a Master’s in Physics from St Stephen’s College in Delhi, a Master’s in Finance from the Massachusetts Institute of Technology (MIT) and a PhD from Tufts University.  In 2019, he authored The Promise of India: How Prime Ministers Nehru to Modi Shaped the Nation (1947–2019). Bhagwati has authored working papers for the World Bank, ICRIER, and CSEP, as well as articles in Indian newspapers.</p>
                  <p>He is currently a Board member of Apollo Tyres.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-11" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing inner_speaker_listing_odd">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Jatin-Gandhi.webp') }}" alt="Mr. Jatin Gandhi" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Mr. Jatin Gandhi</div>
                <div class="inner_speaker_designation">Consultant, BBC</div>
                <div class="inner_speaker_bio" id="speaker-bio-12">
                  <p>Mr. Jatin Gandhi, a journalist with nearly three decades of experience across print, television and digital media, Jatin has worked with leading Indian media organisations including The Indian Express, Jagran, Times and India Today groups, The Hindu, Hindustan Times, Star News and NDTV.</p>
                  <p>Currently a Newsroom Training Consultant with Collective Newsroom, he works on journalism, AI and fact-checking training for newsrooms. He previously served as Executive Editor at Jagran New Media, leading its fact-checking initiatives and OSINT work. A fact-checking and media literacy trainer since 2018, he focuses his current work on information integrity and ethical AI adoption in journalism and research.</p>
                  <p>He also teaches post-graduate journalism students and advises multiple universities on journalism education and curriculum development. A former ICFJ-Knight and Chevening Fellow, he is a published author and international assessor of fact-checking organisations. He lectures journalists, defence officials and other professionals on information and narrative warfare, and on the use of open source intelligence and information literacy to counter falsehoods and propaganda.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-12" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="inner_speaker_listing_devider"></div>
            <div class="inner_speaker_listing">
              <div class="inner_speaker_imgbox">
                <img src="{{ asset('assets/assets/Talmiz-Ahmad.webp') }}" alt="Amb. (Retd.) Talmiz Ahmad" class="img-fluid" width="604" height="604" loading="lazy" decoding="async">
              </div>
              <div class="inner_speaker_contentbox">
                <div class="inner_speaker_name">Amb. (Retd.) Talmiz Ahmad</div>
                <div class="inner_speaker_designation">Former Indian Ambassador to Saudi Arabia, the UAE and Oman</div>
                <div class="inner_speaker_bio" id="speaker-bio-13">
                  <p>Amb. (Retd.) Talmiz Ahmad joined the Indian Foreign Service in 1974. He served as Indian Ambassador to Saudi Arabia twice (2000-03; 2010-11), Oman (2003-04), and the UAE (2007-10). He also served as Additional Secretary for International Cooperation in the Ministry of Petroleum and Natural Gas (2004-06) and as Director General of the Indian Council of World Affairs (ICWA), New Delhi (2006-07). In July 2011, the Saudi Government conferred the King Abdul Aziz Medal First Class on him for his contribution to promoting Indo–Saudi relations.</p>
                  <p>After retiring from foreign service in 2011, he is now a full-time academic and Distinguished Professor of International Studies at Symbiosis International University, Pune.</p>
                  <p>He has published four books on West Asian affairs. His latest book, West Asia at War: Repression, Resistance and Great Power Games, was published by HarperCollins in April 2022; an updated edition is expected in a few months' time.</p>
                  <p>He writes regularly for Indian and West Asian media and lectures on the politics and economics of West Asia, Eurasia, and the Indian Ocean, as well as energy security.</p>
                </div>
                <button type="button" class="inner_speaker_more" aria-expanded="false" aria-controls="speaker-bio-13" hidden>
                  <span class="ism-label">Read more</span>
                  <i class="fa-solid fa-angle-down" aria-hidden="true"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ REGISTER CTA ============ -->
  <section class="cta-band">
    <span class="cta-orb" aria-hidden="true"></span>
    <div class="container cta-inner">
      <div class="cta-text">
        <h2>Want to join the conversation?</h2>
        <p>Registrations are open for both SIU and non-SIU participants.</p>
      </div>
      <div class="cta-actions">
        <a href="https://forms.gle/vkzHRY5cqhwUzh8m9" class="btn-red cta-ghost" target="_blank" rel="noopener">SIU Participants</a>
        <a href="https://forms.easebuzz.in/register/SymbiosisUlxg2/International_Relations_Conference_2027" class="btn-red" target="_blank" rel="noopener">Non SIU Participants</a>
      </div>
    </div>
  </section>
@endsection