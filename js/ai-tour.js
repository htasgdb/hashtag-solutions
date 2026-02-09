/**
 * Hashtag Solutions — AI Voice Tour
 *
 * A conversational AI voice guide that walks visitors through the website.
 * Uses the Web Speech API for narration, smooth-scrolls between sections,
 * and highlights each area as it's discussed.
 */
(function () {
  'use strict';

  if (!('speechSynthesis' in window)) return;

  // ── Tour Script ──────────────────────────────────────────────────
  const steps = [
    {
      target: '#hero',
      label: 'Welcome',
      text: "Welcome to Hashtag Solutions — the only business partner you'll ever need. We're a Cape Town-based company with sixteen specialised divisions, operating across three countries. Whether you're a business looking to scale, or a creator ready to launch your own brand — we've built the infrastructure to make it happen. Let me walk you through what we do.",
    },
    {
      target: '.stats',
      label: 'By the Numbers',
      text: "Here's a quick snapshot of where we are today. Sixteen active divisions — each one a focused team of specialists. Operations in three countries: South Africa, Australia, and Vietnam. Over thirty-five e-commerce operations running simultaneously. And more than ten brands managed end-to-end. These aren't vanity metrics — they're the result of years of building real systems for real businesses.",
    },
    {
      target: '#divisions',
      label: 'Our Divisions',
      text: "This is our divisions overview — sixteen specialities under one roof. From e-commerce development and AI technology, to security solutions, educational technology, and creator services. We handle international trade, warehouse and logistics, product photography through our DigiLab, and we build mobile and web apps. Our payment solutions team integrates gateways and fintech tools. We provide data analytics, customer service operations, and corporate gifting through Giftips SA — with over two hundred and thirty-four thousand brandable products. Plus full-service marketing, business management systems, and strategic consulting. The key here is — you don't need sixteen different vendors. You just need us.",
    },
    {
      target: '.split',
      label: 'For Businesses',
      text: "If you're a business, here's what we bring to the table. End-to-end e-commerce operations on Shopify and custom platforms. AI-powered automation and business intelligence. Warehousing, fulfilment, and logistics handled by our own team. And marketing, advertising, and growth strategy to make sure people actually find you online. We don't just build your store — we manage and scale it.",
    },
    {
      target: '.split--reverse',
      label: 'For Creators',
      text: "Now, if you're a content creator or influencer — this is where it gets really interesting. We don't charge you monthly fees. We build your brand, launch your products, create your Shopify store, handle your content strategy — and we only earn when you sell. It's a pure revenue-share model, meaning zero risk on your side. We've already done this successfully with Waiy, partnered with Daiy Abrahams, and Wags Store with Tasneem. Proven model. Real results.",
    },
    {
      target: '.case-card',
      label: 'Case Studies',
      text: "Don't just take our word for it — here are real results from real clients. J and K Electronics came to us with four physical stores and zero digital presence. We digitised over one thousand products using our DigiLab system and built them a full e-commerce operation. Waiy was built completely from scratch with TikTok creator Daiy Abrahams — two hundred and forty-three thousand followers, a lifestyle brand, and zero creator investment. And Giftips SA? We transformed a local gifting company into a B2B powerhouse with access to over two hundred and thirty-four thousand brandable products and eight branding methods.",
    },
    {
      target: '.division-card[style*="text-align:center"]',
      label: 'Global Presence',
      text: "We're headquartered in Cape Town, South Africa — but our reach goes much further. We have active operations in Australia for Asia-Pacific expansion, market entry, and distribution partnerships. And in Vietnam for manufacturing, sourcing, and South-East Asian trade routes. When we say from Cape Town to the world — we mean it.",
    },
    {
      target: '.testimonial',
      label: 'Testimonials',
      text: "Here's what our partners have to say. J and K Electronics said — quote — Hashtag took our four physical stores and built an entire digital operation from scratch. The DigiLab system alone changed everything. Daiy Abrahams, the creator behind Waiy, said — They didn't ask me for a single rand upfront. They built my brand, launched my products, and we split the revenue. There's no other way. And Giftips SA — Having one partner that handles our website, marketing, gifting operations, and logistics means we can focus on growing our client base instead of managing vendors.",
    },
    {
      target: '.cta-banner',
      label: 'Get Started',
      text: "Ready to transform your business? Whether you're looking to launch, scale, or optimise — we're ready to talk. No pitch decks. No fluff. Just results. You can hit that Get in Touch button right there, or message us directly on WhatsApp. We respond fast.",
    },
    {
      target: '.blog-card',
      label: 'News & Insights',
      text: "We also share what we learn. Our news section covers the state of e-commerce in South Africa, how we built creator brands with zero upfront investment, and practical AI tools that small businesses can actually use today. We believe in transparency — and we share the strategies that are working right now.",
    },
    {
      target: '.section--dark:last-of-type',
      label: 'Stay Connected',
      text: "That's the full tour of Hashtag Solutions. If you'd like to stay in the loop — drop your email in our newsletter. Business insights, product launches, and South African market intelligence. No spam, just the good stuff. Thanks for listening, and welcome to the Hashtag family.",
    },
  ];

  // ── State ────────────────────────────────────────────────────────
  let currentStep = -1;
  let isActive = false;
  let isPaused = false;
  let selectedVoice = null;

  // ── DOM refs ─────────────────────────────────────────────────────
  let widget, btnTrigger, panel, btnPlay, btnPrev, btnNext, btnClose;
  let subtitleEl, labelEl, progressBar, waveBars, stepDotsContainer;

  // ── Styles ───────────────────────────────────────────────────────
  function injectStyles() {
    const css = `
      /* ── Tour Trigger Button ── */
      .tour-trigger {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #0A1628 0%, #00BFA6 100%);
        color: #fff;
        cursor: pointer;
        box-shadow: 0 4px 24px rgba(0,191,166,0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      .tour-trigger:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 32px rgba(0,191,166,0.5);
      }
      .tour-trigger.hidden { display: none; }

      /* ── Tour Panel ── */
      .tour-panel {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        width: 420px;
        max-width: calc(100vw - 40px);
        background: rgba(10, 22, 40, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        border: 1px solid rgba(0, 191, 166, 0.2);
        box-shadow: 0 8px 40px rgba(0,0,0,0.4), 0 0 60px rgba(0,191,166,0.1);
        padding: 0;
        overflow: hidden;
        transform: scale(0.9) translateY(20px);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1), opacity 0.3s ease;
      }
      .tour-panel.active {
        transform: scale(1) translateY(0);
        opacity: 1;
        pointer-events: all;
      }

      /* Progress bar */
      .tour-progress {
        height: 3px;
        background: rgba(255,255,255,0.08);
        width: 100%;
      }
      .tour-progress__bar {
        height: 100%;
        background: linear-gradient(90deg, #00BFA6, #00E5C7);
        width: 0%;
        transition: width 0.5s ease;
        border-radius: 0 2px 2px 0;
      }

      /* Header area */
      .tour-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px 10px;
      }
      .tour-avatar {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #132038, #00BFA6);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }
      .tour-avatar svg { opacity: 0.9; }
      .tour-meta {
        flex: 1;
        min-width: 0;
      }
      .tour-meta__name {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
      }
      .tour-meta__label {
        color: #00BFA6;
        font-size: 12px;
        font-weight: 500;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      /* Waveform */
      .tour-wave {
        display: flex;
        align-items: center;
        gap: 3px;
        height: 28px;
        padding: 0 4px;
      }
      .tour-wave__bar {
        width: 3px;
        border-radius: 2px;
        background: #00BFA6;
        height: 6px;
        transition: height 0.15s ease;
      }
      .tour-wave.speaking .tour-wave__bar {
        animation: tourWave 0.8s ease-in-out infinite;
      }
      .tour-wave__bar:nth-child(1) { animation-delay: 0s; }
      .tour-wave__bar:nth-child(2) { animation-delay: 0.1s; }
      .tour-wave__bar:nth-child(3) { animation-delay: 0.2s; }
      .tour-wave__bar:nth-child(4) { animation-delay: 0.3s; }
      .tour-wave__bar:nth-child(5) { animation-delay: 0.15s; }
      @keyframes tourWave {
        0%, 100% { height: 6px; }
        50% { height: 24px; }
      }
      .tour-wave.paused .tour-wave__bar {
        animation-play-state: paused;
      }

      /* Subtitle */
      .tour-subtitle {
        padding: 6px 20px 14px;
        color: rgba(255,255,255,0.75);
        font-size: 13.5px;
        line-height: 1.6;
        max-height: 110px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,0.15) transparent;
      }
      .tour-subtitle::-webkit-scrollbar { width: 4px; }
      .tour-subtitle::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 2px; }

      /* Step dots */
      .tour-dots {
        display: flex;
        justify-content: center;
        gap: 6px;
        padding: 0 20px 12px;
      }
      .tour-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        transition: background 0.3s ease, transform 0.3s ease;
      }
      .tour-dot.active {
        background: #00BFA6;
        transform: scale(1.4);
      }
      .tour-dot.done {
        background: rgba(0,191,166,0.4);
      }

      /* Controls */
      .tour-controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px 18px;
        border-top: 1px solid rgba(255,255,255,0.06);
      }
      .tour-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.06);
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, transform 0.2s ease;
      }
      .tour-btn:hover { background: rgba(255,255,255,0.12); transform: scale(1.06); }
      .tour-btn--play {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #00BFA6, #00E5C7);
        box-shadow: 0 2px 16px rgba(0,191,166,0.3);
      }
      .tour-btn--play:hover { background: linear-gradient(135deg, #00D4B8, #00F5D4); }
      .tour-btn--close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 30px;
        height: 30px;
        background: rgba(255,255,255,0.08);
      }
      .tour-btn--close:hover { background: rgba(255,50,50,0.25); }

      /* Section highlight */
      .tour-highlight {
        outline: 2px solid rgba(0,191,166,0.4) !important;
        outline-offset: 8px;
        border-radius: 8px;
        transition: outline-color 0.4s ease;
      }

      /* Mobile */
      @media (max-width: 480px) {
        .tour-panel { width: calc(100vw - 24px); right: 12px; bottom: 12px; }
        .tour-trigger { bottom: 16px; right: 16px; width: 52px; height: 52px; }
        .tour-subtitle { font-size: 13px; max-height: 90px; }
      }
    `;
    const style = document.createElement('style');
    style.textContent = css;
    document.head.appendChild(style);
  }

  // ── SVG Icons ────────────────────────────────────────────────────
  const icons = {
    ai: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00BFA6" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>',
    mic: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>',
    play: '<svg width="20" height="20" viewBox="0 0 24 24" fill="#0A1628"><polygon points="6,3 20,12 6,21"/></svg>',
    pause: '<svg width="20" height="20" viewBox="0 0 24 24" fill="#0A1628"><rect x="5" y="3" width="5" height="18" rx="1"/><rect x="14" y="3" width="5" height="18" rx="1"/></svg>',
    prev: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15,18 9,12 15,6"/></svg>',
    next: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9,6 15,12 9,18"/></svg>',
    close: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
  };

  // ── Build DOM ────────────────────────────────────────────────────
  function createUI() {
    // Trigger button
    btnTrigger = document.createElement('button');
    btnTrigger.className = 'tour-trigger';
    btnTrigger.innerHTML = icons.mic;
    btnTrigger.setAttribute('aria-label', 'Start AI voice tour');
    btnTrigger.title = 'AI Voice Tour';
    btnTrigger.addEventListener('click', startTour);

    // Panel
    panel = document.createElement('div');
    panel.className = 'tour-panel';
    panel.style.position = 'fixed';
    panel.innerHTML = `
      <div class="tour-progress"><div class="tour-progress__bar"></div></div>
      <button class="tour-btn tour-btn--close" aria-label="Close tour">${icons.close}</button>
      <div class="tour-header">
        <div class="tour-avatar">${icons.ai}</div>
        <div class="tour-meta">
          <div class="tour-meta__name">Hashtag AI Tour Guide</div>
          <div class="tour-meta__label">Welcome</div>
        </div>
        <div class="tour-wave">
          <div class="tour-wave__bar"></div>
          <div class="tour-wave__bar"></div>
          <div class="tour-wave__bar"></div>
          <div class="tour-wave__bar"></div>
          <div class="tour-wave__bar"></div>
        </div>
      </div>
      <div class="tour-subtitle">Click play to start your AI-guided tour of Hashtag Solutions.</div>
      <div class="tour-dots">${steps.map(() => '<div class="tour-dot"></div>').join('')}</div>
      <div class="tour-controls"></div>
    `;

    // Control buttons
    const controls = panel.querySelector('.tour-controls');

    btnPrev = document.createElement('button');
    btnPrev.className = 'tour-btn';
    btnPrev.innerHTML = icons.prev;
    btnPrev.setAttribute('aria-label', 'Previous section');
    btnPrev.addEventListener('click', prevStep);

    btnPlay = document.createElement('button');
    btnPlay.className = 'tour-btn tour-btn--play';
    btnPlay.innerHTML = icons.play;
    btnPlay.setAttribute('aria-label', 'Play / Pause');
    btnPlay.addEventListener('click', togglePlayPause);

    btnNext = document.createElement('button');
    btnNext.className = 'tour-btn';
    btnNext.innerHTML = icons.next;
    btnNext.setAttribute('aria-label', 'Next section');
    btnNext.addEventListener('click', nextStep);

    controls.appendChild(btnPrev);
    controls.appendChild(btnPlay);
    controls.appendChild(btnNext);

    // Close button
    btnClose = panel.querySelector('.tour-btn--close');
    btnClose.addEventListener('click', stopTour);

    // Cache refs
    subtitleEl = panel.querySelector('.tour-subtitle');
    labelEl = panel.querySelector('.tour-meta__label');
    progressBar = panel.querySelector('.tour-progress__bar');
    waveBars = panel.querySelector('.tour-wave');
    stepDotsContainer = panel.querySelector('.tour-dots');

    document.body.appendChild(btnTrigger);
    document.body.appendChild(panel);
  }

  // ── Voice Selection ──────────────────────────────────────────────
  function pickVoice() {
    const voices = speechSynthesis.getVoices();
    const preferred = [
      'Microsoft Mark',
      'Microsoft David',
      'Microsoft Guy Online',
      'Google UK English Male',
      'Google US English',
      'Daniel',
      'Samantha',
    ];
    for (const name of preferred) {
      const v = voices.find(voice => voice.name.includes(name));
      if (v) return v;
    }
    return voices.find(v => v.lang.startsWith('en')) || voices[0];
  }

  // ── Speech ───────────────────────────────────────────────────────
  function speak(text, onEnd) {
    speechSynthesis.cancel();

    // Split into sentences to avoid the browser cutting off long utterances
    const sentences = text.match(/[^.!?]+[.!?]+/g) || [text];
    let index = 0;

    function speakNext() {
      if (index >= sentences.length || !isActive) {
        waveBars.classList.remove('speaking');
        if (onEnd) onEnd();
        return;
      }

      const utt = new SpeechSynthesisUtterance(sentences[index].trim());
      utt.voice = selectedVoice;
      utt.rate = 0.95;
      utt.pitch = 1.0;
      utt.volume = 1;

      utt.onstart = function () {
        waveBars.classList.add('speaking');
        waveBars.classList.remove('paused');
      };

      utt.onend = function () {
        index++;
        speakNext();
      };

      utt.onerror = function () {
        index++;
        speakNext();
      };

      speechSynthesis.speak(utt);
    }

    speakNext();
  }

  // ── Scroll ───────────────────────────────────────────────────────
  function scrollToElement(selector) {
    const el = document.querySelector(selector);
    if (!el) return;
    const rect = el.getBoundingClientRect();
    const offset = window.scrollY + rect.top - 100;
    window.scrollTo({ top: Math.max(0, offset), behavior: 'smooth' });
  }

  // ── Highlight ────────────────────────────────────────────────────
  let highlightedEl = null;

  function highlightSection(selector) {
    if (highlightedEl) highlightedEl.classList.remove('tour-highlight');
    const el = document.querySelector(selector);
    if (el) {
      el.classList.add('tour-highlight');
      highlightedEl = el;
    }
  }

  function clearHighlight() {
    if (highlightedEl) {
      highlightedEl.classList.remove('tour-highlight');
      highlightedEl = null;
    }
  }

  // ── Update UI ────────────────────────────────────────────────────
  function updateUI() {
    const step = steps[currentStep];
    if (!step) return;

    labelEl.textContent = `${currentStep + 1} of ${steps.length} — ${step.label}`;
    subtitleEl.textContent = step.text;
    subtitleEl.scrollTop = 0;
    progressBar.style.width = `${((currentStep + 1) / steps.length) * 100}%`;

    // Update dots
    const dots = stepDotsContainer.querySelectorAll('.tour-dot');
    dots.forEach((dot, i) => {
      dot.classList.remove('active', 'done');
      if (i === currentStep) dot.classList.add('active');
      else if (i < currentStep) dot.classList.add('done');
    });
  }

  // ── Controls ─────────────────────────────────────────────────────
  function startTour() {
    isActive = true;
    isPaused = false;
    currentStep = -1;
    btnTrigger.classList.add('hidden');
    panel.classList.add('active');
    btnPlay.innerHTML = icons.pause;
    nextStep();
  }

  function stopTour() {
    isActive = false;
    isPaused = false;
    speechSynthesis.cancel();
    clearHighlight();
    panel.classList.remove('active');
    btnTrigger.classList.remove('hidden');
    waveBars.classList.remove('speaking', 'paused');
    currentStep = -1;
  }

  function playStep(index) {
    if (index < 0 || index >= steps.length) {
      // Tour complete
      stopTour();
      return;
    }

    currentStep = index;
    isPaused = false;
    btnPlay.innerHTML = icons.pause;
    updateUI();

    const step = steps[currentStep];
    scrollToElement(step.target);
    highlightSection(step.target);

    speak(step.text, function () {
      if (isActive && !isPaused) {
        // Auto-advance after a short pause
        setTimeout(function () {
          if (isActive && !isPaused) nextStep();
        }, 800);
      }
    });
  }

  function nextStep() {
    if (!isActive) return;
    speechSynthesis.cancel();
    playStep(currentStep + 1);
  }

  function prevStep() {
    if (!isActive) return;
    speechSynthesis.cancel();
    playStep(Math.max(0, currentStep - 1));
  }

  function togglePlayPause() {
    if (!isActive) {
      startTour();
      return;
    }

    if (isPaused) {
      // Resume
      isPaused = false;
      btnPlay.innerHTML = icons.pause;
      speechSynthesis.resume();
      waveBars.classList.remove('paused');
    } else {
      // Pause
      isPaused = true;
      btnPlay.innerHTML = icons.play;
      speechSynthesis.pause();
      waveBars.classList.add('paused');
    }
  }

  // ── Keyboard ─────────────────────────────────────────────────────
  document.addEventListener('keydown', function (e) {
    if (!isActive) return;
    if (e.key === 'Escape') stopTour();
    if (e.key === 'ArrowRight') nextStep();
    if (e.key === 'ArrowLeft') prevStep();
    if (e.key === ' ' && e.target === document.body) {
      e.preventDefault();
      togglePlayPause();
    }
  });

  // ── Init ─────────────────────────────────────────────────────────
  function init() {
    injectStyles();
    createUI();

    // Voices load asynchronously in some browsers
    selectedVoice = pickVoice();
    if (speechSynthesis.onvoiceschanged !== undefined) {
      speechSynthesis.onvoiceschanged = function () {
        selectedVoice = pickVoice();
      };
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
