@extends('layouts.app')

@section('content')
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<section class="hero">
    <div class="intro">
        <h1>Hi, I'm<br><span>Ashima Jain</span></h1>
        <h2>Web Designer & Developer</h2>
        <p>I design and build clean, user-friendly websites and web applications. I'm a results-driven web developer passionate about creating digital experiences that help products succeed.</p>
        <div class="buttons">
            <button class="view"><a class="work-view" href="#work">View My Work</a></button>
            <button class="contact"><a class="work-view" href="#contact">Contact Me</a></button>
        </div>
    </div>

    <div class="intro-right">
        <div class="solar-system">
            <div class="orbit orbit1">
                <div class="planet html">HTML</div>
            </div>
            <div class="orbit orbit2">
                <div class="planet php">PHP</div>
                <div class="planet mysql">MySQL</div>
            </div>
            <div class="orbit orbit3">
                <div class="planet css">CSS</div>
                <div class="planet js">JS</div>
            </div>
            <div class="center-wordpress">
                <span class="wordpress"><img src="https://upload.wikimedia.org/wikipedia/commons/9/98/WordPress_blue_logo.svg" alt="WordPress"/></span>
            </div>
        </div>
    </div>
</section>

<section id="about" class="about-section">
  <div class="about-content">
    <h2>About Me</h2>
    <p>
      Here you can learn more about me, the work I do, and my current skills in programming and technology.
    </p>
  </div>
    <div class="about-wrapper">
    <div class="about-left">
      <h2>Over the years,</h2>
      <p>
        I'm a <strong>WordPress Developer</strong> with over five years of experience in professional WordPress development, I specialize in creating high-quality, responsive, and user-focused websites that help businesses grow online. From custom theme development to plugin integration and performance optimization, I handle every part of the WordPress lifecycle — design, development, maintenance, and redesigns. Whether you're starting from scratch or need improvements on an existing site, I'am here to deliver solutions that meet your goals.
      </p>
      <p>
        I’ve worked with clients and companies around the world, building everything from marketing websites to complex, scalable platforms. My focus is always on delivering fast, elegant, and accessible user experiences that align with your brand and engage your audience. I am an expert in WordPress customization, redesigns, security updates, and creating modern, SEO-optimized web experiences that convert.
      </p>
      <p>
        My experience also includes working with global teams and high-growth startups, leading front-end initiatives and crafting thoughtful digital products. I bring that same level of care and attention to every WordPress project I take on. At the core of what I do is a passion for clean code, great design, and helping businesses succeed online through powerful, flexible, and future-ready websites.
      </p>
      <p class="sec-2"><a href="#contact" class="about-contact">Contact</a></p>
    </div>

    <div class="about-right">
      <h3>My Skills</h3>
      <div class="skills-grid">
        @foreach([
          'HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Laravel',
          'Photoshop', 'Illustrator', 'CorelDraw', 'Canva', 'Powtoon',
          'WordPress', 'SEO', 'Responsive Design', 'Google Analytics',
          'Elementor', 'Divi', 'WP Bakery', 'Gutenberg', 'Beaver',
          'Google Search Console', 'Google Tag Manager',
          'ChatGPT', 'Gemini', 'MidJourney', 'Perplexity'
        ] as $skill)
          <span class="skill-badge">{{ $skill }}</span>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section id="work" class="recent-works-section">
  <div class="recent-works-container">
    <div class="recent-works-container-block">
        <h2 class="section-title">Projects</h2>
        <p class="section-subtitle">Check out real results from my recent projects—each one made a clear, measurable difference for clients businesses.</p>
    </div>

    <div class="works-grid">
      <div class="work-card">
        <div class="work-logo">
          <img src="\images\HJAH_Logo.png" alt="HJAH logo">
        </div>
        <div class="work-info">
          <h3>Helen Joynson Art Heals</h3>
          <a href="https://helenjoynsonartheals.com.au/" target="_blank">helenjoynsonartheals.com.au</a>
        </div>
      </div>

      <div class="work-card">
        <div class="work-logo">
          <img src="\images\avian-logo.png" alt="Avian logo">
        </div>
        <div class="work-info">
          <h3>Avian</h3>
          <a href="https://avian.net.au/">avian.net.au</a>
        </div>
      </div>

      <div class="work-card">
        <div class="work-logo">
          <img src="\images\shemd-logo.png" alt="SheMD logo">
        </div>
        <div class="work-info">
          <h3>SheMD</h3>
          <a href="https://shemdny.com/" target="_blank">shemdny.com</a>
        </div>
      </div>

      <div class="work-card">
        <div class="work-logo">
          <img src="\images\gcm_logo.png" alt="GCM logo">
        </div>
        <div class="work-info">
          <h3>Gay Celebrant Melbourne</h3>
          <a href="https://gaycelebrant.melbourne/" target="_blank">gaycelebrant.melbourne</a>
        </div>
      </div>

      <div class="work-card">
        <div class="work-logo">
          <img src="\images\Pagepotato-logo.png" alt="Page Potato logo">
        </div>
        <div class="work-info">
          <h3>Page Potato</h3>
          <a href="https://pagepotato.com.au/" target="_blank">pagepotato.com.au</a>
        </div>
      </div>

      <div class="work-card">
        <div class="work-logo">
          <img src="\images\everrich-logo.png" alt="Everrich Finance logo">
        </div>
        <div class="work-info">
          <h3>Everrich Finance</h3>
          <a href="https://everrichfinance.com/" target="_blank">everrichfinance.com</a>
        </div>
      </div>
      
    </div>

    <div class="view-all-wrapper">
        <a href="https://wa.me/919667389093" target="_blank" class="view-all-btn">Request Projects</a>
    </div>
  </div>
</section>

<section id="contact" class="contact-info-section">
  <div class="contact-info-wrapper">
    
    <!-- Left Image -->
    <div class="contact-left">
      <img src="\images\get-in-touch.jpg" alt="Get in Touch Illustration" />
    </div>

    <!-- Right Content -->
    <div class="contact-right">
      <h2>Got a project in mind?</h2>
      <p>I'm always happy to chat about website design, development projects, or working together. Feel free to reach out if you have an idea or want to collaborate!</p>

      <div class="contact-details">
        <div class="detail">
          <strong>📍 Address:</strong> Bengaluru, Karnataka, India
        </div>
        <div class="detail">
          <strong>📧 Email:</strong> <a href="mailto:ashimajain3004@gmail.com">ashimajain3004@gmail.com</a>
        </div>
        <div class="detail">
          <strong>📞 Phone:</strong> <a href="tel:+919667389093">+91-96673-89093</a>
        </div>
      </div>
    </div>

  </div>
</section>


<script src="{{ asset('js/hero.js') }}"></script>



@endsection
