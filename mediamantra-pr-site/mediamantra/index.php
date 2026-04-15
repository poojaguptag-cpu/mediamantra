<?php
/**
 * index.php — Media Mantra Corporate PR Agency
 * Main entry point. Assembles all page sections.
 *
 * File structure for htdocs/mediamantra/:
 *   index.php
 *   includes/header.php
 *   includes/footer.php
 *   assets/css/style.css
 *   assets/js/main.js
 *
 * Works out of the box on XAMPP / WAMP.
 */

$page_title = 'Media Mantra — India\'s Premier Corporate PR Agency';

/* ── Services Data ── */
$services = [
  [
    'icon'  => '📡',
    'num'   => '01',
    'title' => 'Corporate Communications',
    'desc'  => 'Craft precise, persuasive corporate narratives that resonate with stakeholders, investors, and the public — from boardroom to newsfeed.',
  ],
  [
    'icon'  => '📰',
    'num'   => '02',
    'title' => 'Media Relations',
    'desc'  => 'Deep editorial relationships with 3,000+ journalists across print, broadcast, and digital to guarantee meaningful, sustained coverage.',
  ],
  [
    'icon'  => '🛡️',
    'num'   => '03',
    'title' => 'Crisis Management',
    'desc'  => 'Rapid-response protocols, 24/7 war room support, and strategic messaging to protect your reputation when it matters most.',
  ],
  [
    'icon'  => '🌐',
    'num'   => '04',
    'title' => 'Digital PR &amp; SEO',
    'desc'  => 'Authoritative backlinks, social storytelling, and search-driven content strategies that build digital authority at scale.',
  ],
  [
    'icon'  => '🎯',
    'num'   => '05',
    'title' => 'Brand Strategy',
    'desc'  => 'Research-backed positioning, identity architecture, and messaging frameworks that differentiate your brand in crowded markets.',
  ],
  [
    'icon'  => '🎤',
    'num'   => '06',
    'title' => 'Events &amp; Activations',
    'desc'  => 'High-impact press conferences, product launches, and brand experiences that generate conversation and earned media.',
  ],
];

/* ── Stats Data ── */
$stats = [
  ['num' => '500', 'suffix' => '+',  'label' => 'Brands Represented',    'sub' => 'Across 12 sectors'],
  ['num' => '18',  'suffix' => 'yr', 'label' => 'Years of Excellence',   'sub' => 'Est. 2005, New Delhi'],
  ['num' => '95',  'suffix' => '%',  'label' => 'Client Retention Rate', 'sub' => 'Industry-leading'],
  ['num' => '3200','suffix' => '+',  'label' => 'Media Placements / yr', 'sub' => 'Guaranteed coverage'],
];

/* ── Highlights Data ── */
$highlights = [
  [
    'featured' => true,
    'tag'      => 'Case Study',
    'title'    => 'Turning a Controversy into a Category Defining Moment',
    'desc'      => 'When a Fortune 500 FMCG faced a product recall threatening two decades of consumer trust, our 72-hour crisis protocol contained the narrative, preserved shelf space, and drove a 40% brand sentiment recovery within 6 weeks.',
    'meta'     => ['Crisis PR', '6-week campaign', '40% recovery'],
    'cta'      => 'Read the case study',
    'large_num'=> null,
  ],
  [
    'featured' => false,
    'tag'      => 'Media Relations',
    'title'    => 'Series B IPO Story Lands on Business Standard Front Page',
    'desc'     => 'Strategic embargoed briefings and exclusive angle pitching secured Tier-1 financial coverage across 11 publications.',
    'meta'     => ['Financial PR', 'IPO Comms'],
    'cta'      => null,
    'large_num'=> null,
  ],
  [
    'featured' => false,
    'tag'      => 'Digital PR',
    'title'    => 'From 0 to 120k Monthly Brand Searches in 90 Days',
    'desc'     => 'A coordinated digital PR and SEO campaign built authoritative backlinks from 80+ domain-authority publications.',
    'meta'     => ['Digital PR', '90-day sprint'],
    'cta'      => null,
    'large_num'=> null,
  ],
  [
    'featured' => false,
    'tag'      => 'Award',
    'title'    => 'PRCI Golden Trumpet — PR Campaign of the Year',
    'desc'     => 'Recognised for our work with a leading healthcare brand on patient advocacy and CSR storytelling.',
    'meta'     => ['PRCI 2023', 'Healthcare Sector'],
    'cta'      => null,
    'large_num'=> '23',
  ],
  [
    'featured' => false,
    'tag'      => 'Brand Strategy',
    'title'    => 'Rebranding a 60-yr Legacy Brand for Gen Z Audiences',
    'desc'     => 'End-to-end brand architecture, tone-of-voice redesign, and influencer integration for a heritage conglomerate.',
    'meta'     => ['Brand Strategy', 'Relaunch 2024'],
    'cta'      => null,
    'large_num'=> null,
  ],
];

/* ── Testimonials Data ── */
$testimonials = [
  [
    'quote'  => 'Media Mantra\'s crisis team turned what could have been our worst quarter into a brand credibility story. Exceptional strategic thinking under pressure.',
    'name'   => 'Rahul Mehta',
    'role'   => 'Chief Marketing Officer, Nexgen Pharma',
    'initials'=> 'RM',
    'color'  => '#5b8def',
  ],
  [
    'quote'  => 'They don\'t just pitch press releases — they build relationships that produce consistent, high-quality editorial coverage month after month.',
    'name'   => 'Priya Sharma',
    'role'   => 'VP Communications, Horizon Fintech',
    'initials'=> 'PS',
    'color'  => '#e07b54',
  ],
  [
    'quote'  => 'Our IPO comms were flawlessly orchestrated. The coverage quality and reach exceeded every benchmark we had set internally.',
    'name'   => 'Aditya Kumar',
    'role'   => 'Founder & CEO, SpaceVenture India',
    'initials'=> 'AK',
    'color'  => '#54c78a',
  ],
];

/* ── Ticker Brands ── */
$ticker_brands = [
  'TechMahindra','Zomato','Tata Motors','HDFC Bank','Infosys','Byju\'s',
  'OYO Rooms','Nykaa','PhonePe','Reliance Jio','Paytm','MakeMyTrip',
];

/* ── Include Header ── */
require_once 'includes/header.php';
?>

<!-- ════════════════════════════════════════════════════════
     HERO SECTION
     ════════════════════════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="container">
    <div class="hero-inner">

      <!-- Copy -->
      <div class="hero-copy">
        <div class="hero-badge">
          <span class="dot"></span>
          Award-winning PR Agency &nbsp;·&nbsp; Est. 2005
        </div>

        <h1 class="hero-title">
          We Shape the
          <em>Stories that</em>
          Shape Markets.
        </h1>

        <p class="hero-sub">
          Media Mantra is India's most trusted corporate communications partner —
          helping brands navigate media, manage perception, and build lasting authority
          in a 24-hour news cycle.
        </p>

        <div class="hero-cta">
          <a href="#contact" class="btn btn-primary">
            Get a Free Proposal &nbsp;→
          </a>
          <a href="#highlights" class="btn btn-outline">
            See Our Work
          </a>
        </div>

        <div class="hero-trust">
          <div class="trust-avatars">
            <span class="ta1">R</span>
            <span class="ta2">P</span>
            <span class="ta3">A</span>
            <span class="ta4">V</span>
          </div>
          <div class="trust-text">
            <strong>Trusted by 500+ brands</strong>
            across India, APAC &amp; the Middle East
          </div>
        </div>
      </div>

      <!-- Visual -->
      <div class="hero-visual">
        <div class="hero-card-main">
          <div class="card-bg">
            <div class="big-text">
              PR &amp; <span>Comms</span><br>Redefined
            </div>
            <p>Strategy · Story · Impact</p>
          </div>
        </div>

        <!-- Float card 1 -->
        <div class="hero-float-card card-1">
          <div class="float-icon fi-green">📈</div>
          <div class="float-info">
            <div class="val">+40%</div>
            <div class="lbl">Brand Sentiment Lift</div>
          </div>
        </div>

        <!-- Float card 2 -->
        <div class="hero-float-card card-2">
          <div class="float-icon fi-blue">🏆</div>
          <div class="float-info">
            <div class="val">PRCI 2024</div>
            <div class="lbl">Agency of the Year</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     CLIENT TICKER STRIP
     ════════════════════════════════════════════════════════ -->
<div class="ticker-section">
  <p class="ticker-label">Trusted by India's most ambitious brands</p>
  <div style="overflow:hidden; display:flex; gap:0;">
    <div class="ticker-track" id="ticker-track">
      <?php foreach ($ticker_brands as $brand): ?>
        <span class="ticker-item">
          <span class="ti-dot"></span>
          <?= htmlspecialchars($brand) ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     STATS SECTION
     ════════════════════════════════════════════════════════ -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <?php foreach ($stats as $i => $stat): ?>
        <div class="stat-card" data-animate data-delay="<?= $i + 1 ?>">
          <div class="stat-num">
            <span data-target="<?= (int)$stat['num'] ?>" data-suffix="<?= htmlspecialchars($stat['suffix']) ?>">
              0<?= htmlspecialchars($stat['suffix']) ?>
            </span>
          </div>
          <div class="stat-label"><?= htmlspecialchars($stat['label']) ?></div>
          <div class="stat-sublabel"><?= htmlspecialchars($stat['sub']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     SERVICES SECTION
     ════════════════════════════════════════════════════════ -->
<section class="services-section" id="services">
  <div class="container">

    <div class="services-header">
      <div class="left">
        <div class="section-label">What We Do</div>
        <h2 class="section-title">
          Communications that<br>
          <em>Drive Results</em>
        </h2>
      </div>
      <div class="right">
        <p>
          From earned media to digital authority — every service we offer is built
          on one foundation: a relentless commitment to measurable impact.
        </p>
        <a href="#contact" class="btn btn-outline">Discuss Your Needs →</a>
      </div>
    </div>

    <div class="services-grid">
      <?php foreach ($services as $i => $svc): ?>
        <div class="service-card" data-animate data-delay="<?= ($i % 3) + 1 ?>">
          <div class="service-num"><?= htmlspecialchars($svc['num']) ?></div>
          <div class="service-icon"><?= $svc['icon'] ?></div>
          <h3 class="service-title"><?= htmlspecialchars($svc['title']) ?></h3>
          <p class="service-desc"><?= $svc['desc'] ?></p>
          <a href="#contact" class="service-link">
            Learn more
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
              <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     ABOUT SECTION
     ════════════════════════════════════════════════════════ -->
<section class="about-section" id="about">
  <div class="container">
    <div class="about-inner">

      <!-- Visual -->
      <div class="about-visual" data-animate>
        <div class="about-img-main">
          <div class="about-img-inner">
            <p>Our Philosophy</p>
            <div class="quote">
              "Every brand has a <span>story worth</span><br>
              telling — we make the<br>
              world listen."
            </div>
          </div>
        </div>
        <div class="about-badge">
          <span class="yr">18+</span>
          <span class="txt">Years of<br>PR Excellence</span>
        </div>
      </div>

      <!-- Content -->
      <div class="about-content" data-animate data-delay="2">
        <div class="section-label">Who We Are</div>
        <h2 class="section-title">
          A PR Firm Built on<br>
          <em>Relationships &amp; Results</em>
        </h2>

        <p>
          Founded in New Delhi in 2005, Media Mantra has grown into India's
          most strategically driven PR agency — with offices in Mumbai,
          Bangalore, and Dubai, and a team of 200+ communications specialists
          who live at the intersection of journalism, strategy, and data.
        </p>
        <p>
          We work with category-defining companies — from unicorn startups
          and Fortune 500 corporations to government bodies and NGOs —
          delivering communications programs that move markets, shape policy,
          and build the reputations that last a generation.
        </p>

        <div class="about-pillars">
          <div class="pillar">
            <div class="pi">🎯</div>
            <div class="pt">Strategy First</div>
            <div class="pd">Every campaign starts with a data-backed comms plan.</div>
          </div>
          <div class="pillar">
            <div class="pi">🤝</div>
            <div class="pt">Relationships</div>
            <div class="pd">3,000+ journalist relationships across all verticals.</div>
          </div>
          <div class="pillar">
            <div class="pi">📊</div>
            <div class="pt">Measurable Impact</div>
            <div class="pd">Proprietary PROI dashboards track every rupee of value.</div>
          </div>
          <div class="pillar">
            <div class="pi">⚡</div>
            <div class="pt">Agile Execution</div>
            <div class="pd">24/7 responsiveness — because news doesn't wait.</div>
          </div>
        </div>

        <div class="awards-strip">
          <div class="award-item"><span>PRCI 2024</span> Agency of the Year</div>
          <div class="award-item"><span>PRWeek Asia</span> Top 10</div>
          <div class="award-item"><span>SABRE Awards</span> South Asia Finalist</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     PR HIGHLIGHTS / CASE STUDIES
     ════════════════════════════════════════════════════════ -->
<section class="highlights-section" id="highlights">
  <div class="container">
    <div class="section-label" data-animate>Recent Work</div>
    <h2 class="section-title" data-animate data-delay="2">
      Stories We've <em>Told &amp; Sold</em>
    </h2>

    <div class="highlights-grid">
      <?php foreach ($highlights as $i => $h): ?>
        <div class="highlight-card <?= $h['featured'] ? 'featured' : '' ?>" data-animate data-delay="<?= $i % 3 + 1 ?>">

          <?php if ($h['large_num']): ?>
            <div class="hc-large-num">
              <?= htmlspecialchars($h['large_num']) ?><span>+</span>
            </div>
            <div style="font-size:0.75rem;color:rgba(255,255,255,0.4);letter-spacing:.08em;text-transform:uppercase;margin-bottom:12px;">
              Industry Awards Won
            </div>
          <?php endif; ?>

          <span class="hc-tag"><?= htmlspecialchars($h['tag']) ?></span>
          <h3 class="hc-title"><?= htmlspecialchars($h['title']) ?></h3>
          <p class="hc-desc"><?= htmlspecialchars($h['desc']) ?></p>

          <?php if (!empty($h['meta'])): ?>
            <div class="hc-meta">
              <?php foreach ($h['meta'] as $mi => $m): ?>
                <?php if ($mi > 0): ?><span class="dot"></span><?php endif; ?>
                <?= htmlspecialchars($m) ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ($h['cta']): ?>
            <a href="#contact" class="hc-cta" style="margin-top:24px;display:inline-flex;align-items:center;gap:8px;">
              <?= htmlspecialchars($h['cta']) ?> →
            </a>
          <?php endif; ?>

        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     TESTIMONIALS
     ════════════════════════════════════════════════════════ -->
<section class="testimonials-section" id="testimonials">
  <div class="container">
    <div class="section-label" data-animate>Client Voices</div>
    <h2 class="section-title" data-animate data-delay="2">
      What Our <em>Clients Say</em>
    </h2>

    <div class="testimonials-grid">
      <?php foreach ($testimonials as $i => $t): ?>
        <div class="testimonial-card" data-animate data-delay="<?= $i + 1 ?>">
          <div class="tc-stars">★★★★★</div>
          <p class="tc-quote">"<?= htmlspecialchars($t['quote']) ?>"</p>
          <div class="tc-author">
            <div class="tc-avatar" style="background:<?= $t['color'] ?>;">
              <?= htmlspecialchars($t['initials']) ?>
            </div>
            <div>
              <div class="tc-name"><?= htmlspecialchars($t['name']) ?></div>
              <div class="tc-role"><?= htmlspecialchars($t['role']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════
     CONTACT SECTION
     ════════════════════════════════════════════════════════ -->
<section class="contact-section" id="contact">
  <div class="container">
    <div class="contact-inner">

      <!-- Info -->
      <div class="contact-info" data-animate>
        <div class="section-label">Get In Touch</div>
        <h2>
          Let's Build Your<br>
          <em>PR Strategy</em>
        </h2>
        <p>
          Whether you need crisis support, an IPO communications plan,
          or a long-term brand narrative — our team is ready to help.
          Fill in the form and a strategist will reach out within 24 hours.
        </p>

        <div class="contact-details">
          <div class="contact-item">
            <div class="ci-icon">📍</div>
            <div>
              <div class="ci-label">Head Office</div>
              <div class="ci-val">Connaught Place, New Delhi — 110001</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="ci-icon">📞</div>
            <div>
              <div class="ci-label">Phone</div>
              <div class="ci-val">+91 11 4567 8900</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="ci-icon">✉️</div>
            <div>
              <div class="ci-label">Email</div>
              <div class="ci-val">hello@mediamantra.in</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="ci-icon">🕐</div>
            <div>
              <div class="ci-label">Response Time</div>
              <div class="ci-val">Within 24 business hours</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="contact-form-wrap" data-animate data-delay="2">
        <h3>Send Us a Message</h3>
        <p>We'll get back to you with a tailored proposal — no obligation.</p>

        <form id="contact-form" method="POST" action="#contact" novalidate>

          <div class="form-row">
            <div class="form-group">
              <label for="first_name">First Name *</label>
              <input type="text" id="first_name" name="first_name" placeholder="Rahul" required />
            </div>
            <div class="form-group">
              <label for="last_name">Last Name *</label>
              <input type="text" id="last_name" name="last_name" placeholder="Sharma" required />
            </div>
          </div>

          <div class="form-group">
            <label for="email">Work Email *</label>
            <input type="email" id="email" name="email" placeholder="rahul@company.com" required />
          </div>

          <div class="form-group">
            <label for="company">Company / Organisation</label>
            <input type="text" id="company" name="company" placeholder="Acme Corp" />
          </div>

          <div class="form-group">
            <label for="service">Service of Interest</label>
            <select id="service" name="service">
              <option value="">— Select a service —</option>
              <option value="corporate">Corporate Communications</option>
              <option value="media">Media Relations</option>
              <option value="crisis">Crisis Management</option>
              <option value="digital">Digital PR &amp; SEO</option>
              <option value="brand">Brand Strategy</option>
              <option value="events">Events &amp; Activations</option>
              <option value="other">Other / Not Sure</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message">Tell Us About Your Goals *</label>
            <textarea id="message" name="message" rows="4"
              placeholder="Briefly describe your communications challenge or goal…" required></textarea>
          </div>

          <p class="form-notice">
            🔒 Your information is kept strictly confidential and never shared with third parties.
          </p>

          <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">
            Send Message →
          </button>

          <!-- Success state (shown via JS) -->
          <div class="form-success" id="form-success" role="alert">
            ✅ &nbsp; Thanks! Your message was sent. We'll respond within 24 hours.
          </div>

        </form>
      </div>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
