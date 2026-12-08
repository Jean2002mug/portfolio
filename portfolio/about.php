<?php
$title = 'About & Résumé';
$description = 'Jean Michel Mugabe’s résumé, including software development experience, projects, technical skills, AWS certifications, and personal background.';
$resumePdf = 'assets/files/Jean_Michel_Mugabe_Resume_2026.pdf';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="wrap">
  <header class="page-intro resume-intro">
    <div>
      <p class="kicker"><span></span>About me</p>
      <h1>Résumé<span class="period">.</span></h1>
      <p class="resume-lead">I’m Jean Michel Mugabe, a software developer in Canada. I build APIs and integrations, from marketplace services to financial imports for childcare centres.</p>
    </div>
    <div class="resume-file">
      <p class="meta">2026 résumé · One-page PDF</p>
      <a class="button" href="<?= $resumePdf ?>" download>Download résumé</a>
      <a class="line-link" href="<?= $resumePdf ?>">Open PDF</a>
    </div>
  </header>

  <nav class="resume-nav" aria-label="On this page">
    <a href="#work">Experience</a>
    <a href="#resume-projects">Projects</a>
    <a href="#skills">Skills</a>
    <a href="#education">Education</a>
    <a href="#background">Personal background</a>
  </nav>

  <div class="resume-columns">
    <div class="resume-history">
      <section id="work" aria-labelledby="experience-title">
        <h2 id="experience-title">Experience</h2>
        <article class="resume-role">
          <p class="role-meta">Attendify <span>·</span> Full-time contract</p>
          <h3>Junior Software Developer</h3>
          <p class="role-date">July 2025 – March 2026</p>
          <ul>
            <li>Shipped billing, payroll, attendance, reporting, and provider payment changes for a childcare platform serving over 200 centres, using PHP, JavaScript, and MySQL.</li>
            <li>Traced production defects through application logic and SQL queries, then verified fixes in test and production.</li>
            <li>Built a C# integration with Sage ETS to automate financial data imports. Gathered requirements from stakeholders and documented the changes.</li>
          </ul>
          <a class="line-link" href="projects.php#attendify">Attendify Forum</a>
        </article>
      </section>

      <section aria-labelledby="volunteer-title">
        <h2 id="volunteer-title">Volunteer development</h2>
        <article class="resume-role">
          <p class="role-meta">DevPro Toronto</p>
          <h3>Backend Developer</h3>
          <p class="role-date">October 2026 – present</p>
          <p>I build a Django REST API backed by PostgreSQL for a marketplace that connects clients with tradespeople. On a team of three to five, I work with design and AI teammates to turn user requirements into endpoints and data models.</p>
        </article>
        <article class="resume-role">
          <p class="role-meta">Samawada</p>
          <h3>Technology &amp; Automation Specialist</h3>
          <p class="role-date">July 2026 – present</p>
          <p>I documented requirements for n8n workflows the team now uses to reduce manual work. I also built an API gateway and microservices with NestJS, PostgreSQL, Redis, RabbitMQ, and Docker.</p>
        </article>
      </section>

      <section id="resume-projects" aria-labelledby="projects-title">
        <h2 id="projects-title">Selected projects</h2>
        <dl class="resume-projects">
          <dt><a href="projects.php#airseparator">AirSeparator</a></dt>
          <dd>A C++ and React aircraft separation tool with interactive maps, REST APIs, and automated tests. The Docker demo shows how the engine evaluates each pair of aircraft.</dd>
          <dt>Freshera Find</dt>
          <dd>An ASP.NET Core recommendation API that requests structured JSON from Gemini. Python evaluation tests check the responses.</dd>
          <dt><a href="projects.php#matoslog">MatosLog</a></dt>
          <dd>An offline workout tracker for iOS and Android. It uses React Native, TypeScript, and SQLite for workout logs, timers, and history, with tests in Jest.</dd>
          <dt><a href="projects.php#sightreading">Sightreading App</a></dt>
          <dd>A JavaFX desktop application for sight-reading practice. It reads MIDI input in real time and ships as an installable build.</dd>
        </dl>
      </section>
    </div>

    <div class="resume-credentials">
      <section id="skills">
        <h2>Technical skills</h2>
        <dl class="skill-list">
          <dt>Languages</dt><dd>C#, Python, Java, JavaScript, TypeScript, SQL, PHP, C++</dd>
          <dt>Frameworks &amp; runtimes</dt><dd>.NET, ASP.NET Core, Django, Node.js, NestJS, Spring Boot, React, React Native</dd>
          <dt>Data &amp; cloud</dt><dd>PostgreSQL, MySQL, SQL Server, Redis, RabbitMQ, AWS, Azure, Docker</dd>
          <dt>Practices &amp; tools</dt><dd>REST APIs, automated testing with Jest and Python, CI/CD, Git, GitHub, Linux, n8n, Jira</dd>
        </dl>
      </section>
      <section id="education">
        <h2>Education</h2>
        <h3>B.Sc. in Computer Science</h3>
        <p>Mount Allison University<br>Minor in Astronomy</p>
        <p class="role-date">Sackville, NB · May 2025</p>
      </section>
      <section>
        <h2>Certifications &amp; training</h2>
        <ul class="certifications">
          <li>AWS Certified Solutions Architect – Associate</li>
          <li>AWS Certified Cloud Practitioner</li>
        </ul>
        <p>In 2026 I completed AWS labs in Cloud Computing Essentials (SimuLearn), Amazon S3, and AWS KMS.</p>
      </section>
    </div>
  </div>

  <section id="background" class="personal-background" aria-labelledby="background-title">
    <img src="assets/images/AboutMeBackground.jpg" width="2992" height="2992" alt="Jean Michel at a desk in front of bookshelves" loading="lazy">
    <div>
      <h2 id="background-title">Personal background<span class="period">.</span></h2>
      <p>At Saint Peter’s Mission School I studied general science, including physics and geography. At Mount Allison I paired computer science with astronomy. The Gravity Calculator grew out of wanting to try the equations I was learning and see how the answers changed.</p>
      <p>Music gave me another reason to write software. I play drums, and on the Sightreading App I worked on a question musicians face during practice: how do you know right away whether you played the note on the page?</p>
      <a class="line-link" href="hobbies.php">Music, books, and other interests</a>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
