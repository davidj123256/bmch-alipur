<?php
/**
 * Homepage. WordPress uses this file for the site's front page automatically.
 *
 * @package bmch-alipur
 */

get_header();
?>

<main id="content">

<!-- Hero -->
<section id="top" class="alt">
  <div class="wrap split hero">
    <div>
      <div class="eyebrow">Serving Cachar since 1935</div>
      <h1>Quality care for every person who comes through our doors</h1>
      <p class="hero-lead">A 70-bed mission hospital in Alipur, Assam, offering medical, surgical and maternity care, training nurses since 1953, and reaching out to the villages around us.</p>
      <div class="btn-row">
        <a href="#visit" class="btn btn-primary">Plan your visit</a>
        <a href="#departments" class="btn btn-outline">Our services</a>
      </div>
    </div>
    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/buildings/hospital-entrance.jpg' ) ); ?>" alt="The entrance and School of Nursing building of Burrows Memorial Christian Hospital" class="photo photo-wide">
  </div>
</section>

<!-- Figures -->
<section aria-label="The hospital in numbers" class="figures">
  <div class="wrap">
    <div><div class="figure-num">70</div><div class="figure-label">beds, including 10 ICU beds</div></div>
    <div><div class="figure-num">30,000+</div><div class="figure-label">outpatient visits a year</div></div>
    <div><div class="figure-num">840</div><div class="figure-label">babies born a year</div></div>
    <div><div class="figure-num">1953</div><div class="figure-label">School of Nursing founded</div></div>
  </div>
</section>

<!-- About -->
<section id="about">
  <div class="wrap section">
    <div class="split">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/buildings/main-building.jpg' ) ); ?>" alt="The main hospital building in Alipur" class="photo">
      <div>
        <h2>About us</h2>
        <p class="text">Burrows Memorial Christian Hospital was founded in 1935 by Dr. Crozier and other missionaries to serve the people of Assam. When the hospital was burned down about twelve years later, the staff rebuilt it and carried on.</p>
        <p class="text">Since 2000 we have been part of the Emmanuel Hospital Association, a network of mission hospitals across North India. [MISSION STATEMENT FROM THE HOSPITAL]</p>
        <a href="#about" class="link-strong">Read our story</a>
      </div>
    </div>
    <h3 class="journey-title">Our journey</h3>
    <div class="timeline">
      <div class="milestone"><div class="milestone-year">1935</div><div class="milestone-text">Hospital founded by Dr. Crozier</div></div>
      <div class="milestone"><div class="milestone-year">[YEAR]</div><div class="milestone-text">Hospital burned down and rebuilt by its staff</div></div>
      <div class="milestone"><div class="milestone-year">1953</div><div class="milestone-text">School of Nursing opens</div></div>
      <div class="milestone"><div class="milestone-year">2000</div><div class="milestone-text">Joins the Emmanuel Hospital Association</div></div>
    </div>
  </div>
</section>

<!-- Departments -->
<section id="departments" class="alt">
  <div class="wrap section">
    <h2 class="title-tight">Departments and services</h2>
    <p class="intro">Specialist care close to home, with surgery, maternity care and a 10-bed intensive care unit.</p>
    <div class="cards">
      <div class="card"><h3>General Medicine</h3><p>[SHORT DESCRIPTION]</p></div>
      <div class="card"><h3>Surgery</h3><p>Including endoscopic and laparoscopic (keyhole) surgery.</p></div>
      <div class="card"><h3>Obstetrics and Gynaecology</h3><p>Care for mothers before, during and after birth.</p></div>
      <div class="card"><h3>Paediatrics</h3><p>[SHORT DESCRIPTION]</p></div>
      <div class="card"><h3>Urology</h3><p>[SHORT DESCRIPTION]</p></div>
      <div class="card"><h3>Intensive Care</h3><p>A 10-bed ICU for patients who need close care.</p></div>
      <div class="card"><h3>Palliative Care</h3><p>Comfort and support for patients with serious illness and their families.</p></div>
      <div class="card"><h3>Mental Health</h3><p>[SHORT DESCRIPTION]</p></div>
    </div>
  </div>
</section>

<!-- Nursing -->
<section id="nursing">
  <div class="wrap section split">
    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nursing/nurses-on-ward.jpg' ) ); ?>" alt="A nurse caring for patients on a hospital ward" class="photo">
    <div>
      <div class="eyebrow">School of Nursing</div>
      <h2 class="title-after-eyebrow">Training nurses since 1953</h2>
      <p class="text">One of the oldest nursing schools in North East India. We admit 20 students each year.</p>
      <ul class="facts">
        <li>Courses: [COURSES OFFERED]</li>
        <li>Admissions open: [MONTHS]</li>
        <li>Eligibility: [ELIGIBILITY]</li>
      </ul>
      <a href="#nursing" class="btn btn-primary">Admissions information</a>
    </div>
  </div>
</section>

<!-- Community -->
<section id="community" class="alt">
  <div class="wrap section">
    <h2 class="title-tight">Community health</h2>
    <p class="intro">Our care reaches beyond the hospital to the villages and families around Alipur.</p>
    <div class="cards">
      <div class="card card-top"><h3>Free antenatal care</h3><p>Free check-ups and ultrasound scans for pregnant women on [DAYS].</p></div>
      <div class="card card-top"><h3>Health camps</h3><p>Diagnostic and surgical camps in outlying villages.</p></div>
      <div class="card card-top"><h3>Village health leaders</h3><p>Training local leaders in basic primary health care, with CMC Vellore.</p></div>
      <div class="card card-top"><h3>Relief work</h3><p>Free clinics for families displaced by floods or unrest.</p></div>
    </div>
  </div>
</section>

<!-- Visit -->
<section id="visit">
  <div class="wrap section">
    <h2 class="title-spaced">Patients and visitors</h2>
    <div class="visit-grid">
      <div><h3>Outpatient hours</h3><p>[OPD DAYS AND HOURS]<br>Emergency care is open 24 hours.</p></div>
      <div><h3>Visiting hours</h3><p>[VISITING HOURS AND RULES]</p></div>
      <div><h3>Getting here</h3><p>Alipur, near Silchar, Cachar district, Assam. [DIRECTIONS FROM SILCHAR]</p></div>
    </div>
  </div>
</section>

<!-- Careers and support -->
<section class="alt">
  <div class="wrap section panels">
    <div id="careers" class="panel">
      <h2>Work with us</h2>
      <p>Doctors, nurses and staff who want to serve the people of North East India. See current openings and volunteer placements.</p>
      <a href="#careers" class="link-strong">View openings</a>
    </div>
    <div id="support" class="panel panel-dark">
      <h2>Support our work</h2>
      <p>Your gift helps us care for patients who cannot afford treatment, equip our wards and build a new College of Nursing.</p>
      <a href="#support" class="btn btn-light">Ways to give</a>
    </div>
  </div>
</section>

</main>

<?php
get_footer();
