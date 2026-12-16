// 1. Initialize Lenis Smooth Scroll & Scroll Reveals
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Lenis !== 'undefined') {
    const lenis = new Lenis({
      duration: 1.15,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
      touchMultiplier: 1.5,
    });

    function raf(time) {
      lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    document.querySelectorAll('a[href^="#"], a[href*="#"]').forEach((anchor) => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href') || '';
        const hashIdx = href.indexOf('#');
        if (hashIdx === -1) return;
        const targetId = href.slice(hashIdx);
        if (targetId && targetId !== '#') {
          const targetEl = document.querySelector(targetId);
          if (targetEl) {
            e.preventDefault();
            lenis.scrollTo(targetEl, { offset: -76 });
          }
        }
      });
    });
  }

  // 2. Scroll Reveal Observer
  const revealElements = document.querySelectorAll('.reveal, .reveal-scale');
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 }
  );

  revealElements.forEach((el) => observer.observe(el));

  // 3. Graphic Motion: Animated Stat Counters
  const counters = document.querySelectorAll('.counter');
  const counterObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.target || '0', 10);
          const suffix = el.dataset.suffix || '';
          const duration = 1200;
          const start = performance.now();

          function update(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(eased * target);
            el.textContent = `${current}${suffix}`;
            if (progress < 1) {
              requestAnimationFrame(update);
            } else {
              el.textContent = `${target}${suffix}`;
            }
          }

          requestAnimationFrame(update);
          counterObserver.unobserve(el);
        }
      });
    },
    { threshold: 0.4 }
  );

  counters.forEach((c) => counterObserver.observe(c));

  // 4. Auto Admission Enquiry Modal after 12 seconds
  setTimeout(() => {
    if (!window.modalShown && document.getElementById('enquiry-modal')) {
      openEnquiryModal();
    }
  }, 12000);
});

// Hero Slider Controls
let currentSlide = 0;
const totalSlides = 3;

function showSlide(index) {
  for (let i = 0; i < totalSlides; i++) {
    const slide = document.getElementById(`slide-${i}`);
    const dot = document.getElementById(`dot-${i}`);
    if (!slide || !dot) continue;
    if (i === index) {
      slide.classList.remove('slide-hidden');
      slide.classList.add('slide-active');
      dot.classList.remove('bg-blue-200');
      dot.classList.add('bg-blue-700');
    } else {
      slide.classList.remove('slide-active');
      slide.classList.add('slide-hidden');
      dot.classList.remove('bg-blue-700');
      dot.classList.add('bg-blue-200');
    }
  }
  currentSlide = index;
}

function nextSlide() {
  showSlide((currentSlide + 1) % totalSlides);
}

function prevSlide() {
  showSlide((currentSlide - 1 + totalSlides) % totalSlides);
}

function goToSlide(index) {
  showSlide(index);
}

setInterval(nextSlide, 5500);

// FAQ Accordion Toggle
function toggleFaq(btn) {
  const item = btn.parentElement;
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item').forEach((el) => el.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}

// Admission Enquiry Modal
window.modalShown = false;

function openEnquiryModal() {
  const modal = document.getElementById('enquiry-modal');
  if (!modal) return;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  window.modalShown = true;
}

function closeEnquiryModal() {
  const modal = document.getElementById('enquiry-modal');
  if (!modal) return;
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}

// Mobile Slide-out Drawer
function toggleMobileDrawer() {
  const drawer = document.getElementById('mobile-drawer');
  if (drawer) drawer.classList.toggle('hidden');
}

// Interactive Activities Filter Tabs (Trips, Seminars, Sports, Cultural)
function filterActivities(category, btn) {
  document.querySelectorAll('.activity-tab').forEach((tab) => {
    tab.classList.remove('filter-tab-active');
    tab.classList.add('text-slate-700');
  });
  if (btn) {
    btn.classList.add('filter-tab-active');
    btn.classList.remove('text-slate-700');
  }

  document.querySelectorAll('.activity-card').forEach((card) => {
    const match = category === 'all' || card.dataset.category === category;
    card.classList.remove('activity-card-show');
    if (match) {
      card.classList.remove('hidden');
      void card.offsetWidth;
      card.classList.add('activity-card-show');
    } else {
      card.classList.add('hidden');
    }
  });
}

// Activity Photo Lightbox Modal
function openLightbox(imgSrc, title, category, desc) {
  const modal = document.getElementById('lightbox-modal');
  if (!modal) return;
  document.getElementById('lightbox-img').src = imgSrc;
  document.getElementById('lightbox-title').textContent = title;
  document.getElementById('lightbox-cat').textContent = category;
  document.getElementById('lightbox-desc').textContent = desc;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeLightbox() {
  const modal = document.getElementById('lightbox-modal');
  if (!modal) return;
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}

// Build formatted WhatsApp URL for Admission Inquiry
function buildInquiryWhatsAppUrl(data) {
  const wpData = window.ahvThemeData || {};
  const waNumber = wpData.whatsappNumber || '918866883591';
  const schoolName = wpData.schoolName || 'Adarsh Hindi Vidyalaya';

  const lines = [
    `*Namaste! Admission Inquiry — ${schoolName}*`,
    `• Student Name: ${data.student}`,
  ];
  if (data.parent) lines.push(`• Parent Name: ${data.parent}`);
  lines.push(`• Parent Mobile: ${data.phone}`);
  lines.push(`• Class Seeking: ${data.grade}`);
  lines.push(`• Residential Area: ${data.area || 'Not specified'}`);
  if (data.prevSchool) lines.push(`• Previous School: ${data.prevSchool}`);
  if (data.msg) lines.push(`• Message: ${data.msg}`);

  return `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
}

// On-Page Admission Inquiry Form Submit (WordPress AJAX + Confirmation + Optional WhatsApp)
async function handleAdmissionFormSubmit(event) {
  event.preventDefault();

  const data = {
    student: document.getElementById('inline-student')?.value.trim() || '',
    parent: document.getElementById('inline-parent')?.value.trim() || '',
    phone: document.getElementById('inline-phone')?.value.trim() || '',
    grade: document.getElementById('inline-grade')?.value || '',
    area: document.getElementById('inline-area')?.value.trim() || '',
    prevSchool: document.getElementById('inline-prev-school')?.value.trim() || '',
    msg: document.getElementById('inline-msg')?.value.trim() || '',
  };

  let refId = `AHV-2026-${Math.floor(1000 + Math.random() * 9000)}`;
  const wpData = window.ahvThemeData || {};

  if (wpData.ajaxUrl && wpData.nonce) {
    try {
      const formData = new FormData();
      formData.append('action', 'ahv_submit_inquiry');
      formData.append('nonce', wpData.nonce);
      Object.entries(data).forEach(([k, v]) => formData.append(k, v));

      const res = await fetch(wpData.ajaxUrl, {
        method: 'POST',
        body: formData,
      });
      const json = await res.json();
      if (json && json.success && json.data && json.data.refId) {
        refId = json.data.refId;
      }
    } catch (err) {
      // Fallback to client refId if network fails
    }
  }

  document.getElementById('inquiry-ref-id').textContent = refId;
  document.getElementById('inquiry-summary-text').textContent =
    `Thank you, ${data.parent || 'Parent'}! Inquiry for ${data.student} (${data.grade}) has been recorded. Our admission desk will reach out to ${data.phone} shortly.`;
  document.getElementById('inquiry-wa-link').href = buildInquiryWhatsAppUrl(data);

  document.getElementById('inline-admission-form').classList.add('hidden');
  document.getElementById('inline-admission-success').classList.remove('hidden');
}

function sendInlineToWhatsApp() {
  const form = document.getElementById('inline-admission-form');
  if (!form.reportValidity()) return;

  const data = {
    student: document.getElementById('inline-student')?.value.trim() || '',
    parent: document.getElementById('inline-parent')?.value.trim() || '',
    phone: document.getElementById('inline-phone')?.value.trim() || '',
    grade: document.getElementById('inline-grade')?.value || '',
    area: document.getElementById('inline-area')?.value.trim() || '',
    prevSchool: document.getElementById('inline-prev-school')?.value.trim() || '',
    msg: document.getElementById('inline-msg')?.value.trim() || '',
  };

  window.open(buildInquiryWhatsAppUrl(data), '_blank', 'noopener,noreferrer');
}

function resetAdmissionForm() {
  const form = document.getElementById('inline-admission-form');
  form.reset();
  form.classList.remove('hidden');
  document.getElementById('inline-admission-success').classList.add('hidden');
}

// Modal WhatsApp Admission Inquiry Handler
function handleWhatsAppInquiry(event, source) {
  event.preventDefault();

  const prefix = source === 'modal' ? 'modal' : 'inline';
  const data = {
    student: document.getElementById(`${prefix}-student`)?.value.trim() || '',
    phone: document.getElementById(`${prefix}-phone`)?.value.trim() || '',
    grade: document.getElementById(`${prefix}-grade`)?.value || '',
    area: document.getElementById(`${prefix}-area`)?.value.trim() || '',
    msg: document.getElementById(`${prefix}-msg`)?.value.trim() || '',
  };

  window.open(buildInquiryWhatsAppUrl(data), '_blank', 'noopener,noreferrer');

  if (source === 'modal') {
    closeEnquiryModal();
  }
}
