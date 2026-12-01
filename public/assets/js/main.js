function exportProfileToPdf() {
  window.print();
}

﻿let currentRole = 'student';

// ── PROFILE PLACEHOLDER SYNC ──
// Adds/removes .pv-empty on view-mode fields so empty ones render as muted placeholders.
function syncPvEmpty() {
  document.querySelectorAll('.pv-field').forEach(el => {
    el.classList.toggle('pv-empty', el.textContent.trim() === '—');
  });
}
document.addEventListener('DOMContentLoaded', () => {
  syncPvEmpty();

  // Restore active student tab if it exists
  const activeTab = sessionStorage.getItem('activeStudentTab');
  if (activeTab && document.getElementById('sv-' + activeTab)) {
    showStudentView(activeTab);
  }
  // ── BURGER MENU TOGGLE ──
  const burgerToggle = document.getElementById('burgerToggle');
  if (burgerToggle) {
    burgerToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      document.body.classList.toggle('sidebar-open');
    });

    document.addEventListener('click', (e) => {
      // Close if clicking outside the sidebar when it's open, but not if clicking the burger itself
      if (document.body.classList.contains('sidebar-open')) {
        const sidebar = document.querySelector('.sidebar') || document.querySelector('aside');
        if (sidebar && !sidebar.contains(e.target) && !e.target.closest('#burgerToggle')) {
          document.body.classList.remove('sidebar-open');
        }
      }
    });
  }

  // ── LIVE MESSAGING AUTO-INIT ──
  initLiveMessaging();
});

function showPage(p) {
  document.querySelectorAll('.page').forEach(el => el.classList.remove('active'));
  document.getElementById('page-' + p).classList.add('active');
  window.scrollTo(0, 0);

  // Sync nav: active state and Login button visibility
  const isLanding = (p === 'landing');
  const homeBtn = document.querySelector('.nav-link[onclick*="landing"]');
  if (homeBtn) {
    document.querySelectorAll('.nav-link').forEach(b => b.classList.remove('active'));
    if (isLanding) homeBtn.classList.add('active');
  }
  const loginBtn = document.querySelector('.btn-login');
  if (loginBtn) loginBtn.style.display = isLanding ? '' : 'none';
}

function openModal() { document.getElementById('loginModal').classList.add('open'); }
function closeModal() { document.getElementById('loginModal').classList.remove('open'); }
function closeModalOnOverlay(e) { if (e.target === document.getElementById('loginModal')) closeModal(); }

function switchTab(t, e) {
  document.querySelectorAll('.tab').forEach((el, idx) => {
    el.classList.remove('active');
    if (t === 'login' && idx === 0) el.classList.add('active');
    if (t === 'register' && idx === 1) el.classList.add('active');
  });
  if (e && e.target) {
    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
    e.target.classList.add('active');
  }
  const lf = document.getElementById('loginForm');
  const rf = document.getElementById('registerForm');
  if (lf) lf.style.display = t === 'login' ? 'block' : 'none';
  if (rf) rf.style.display = t === 'register' ? 'block' : 'none';
}

function selectRole(r) {
  currentRole = r;
  document.querySelectorAll('.role-btn').forEach(el => el.classList.remove('active'));
  document.getElementById('role-' + r).classList.add('active');
}

// ── Helper: base API URL ──
const API = (window.BASE_URL || '');

// ── Shared UI helpers ──
function setModalError(id, msg) {
  const el = document.getElementById(id);
  if (!el) return;
  el.textContent = msg;
  el.style.display = msg ? 'block' : 'none';
}

function showLoginNotice(msg, type = 'error') {
  const errEl = document.getElementById('login-error');
  if (!errEl) return;
  if (!msg) {
    errEl.style.display = 'none';
    return;
  }
  errEl.textContent = msg;
  if (type === 'success') {
    errEl.style.background = '#f0faf4';
    errEl.style.border = '1px solid #6ee7b7';
    errEl.style.color = '#065f46';
  } else {
    errEl.style.background = '#fff0f0';
    errEl.style.border = '1px solid #fca5a5';
    errEl.style.color = '#dc2626';
  }
  errEl.style.display = 'block';
}

function doLogin() {
  const emailEl = document.getElementById('login-email');
  const passwordEl = document.getElementById('login-password');
  const errEl = document.getElementById('login-error');
  const btn = document.getElementById('login-btn');

  const email = emailEl ? emailEl.value.trim() : '';
  const password = passwordEl ? passwordEl.value : '';

  if (errEl) errEl.style.display = 'none';

  if (!email || !password) {
    showLoginNotice('Please enter your email and password.', 'error');
    return;
  }

  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Signing in...';
  }

  fetch(API + '/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password })
  })
    .then(async r => {
      let data;
      try {
        data = await r.json();
      } catch (_) {
        throw new Error('Server returned an invalid response.');
      }
      return data;
    })
    .then(data => {
      if (data.ok) {
        window.location.href = data.redirect;
      } else {
        showLoginNotice(data.error || 'Invalid credentials. Please try again.', 'error');
        if (btn) { btn.disabled = false; btn.textContent = 'Sign In'; }
      }
    })
    .catch(err => {
      console.error('Login fetch error:', err);
      showLoginNotice('Network error. Make sure the server is reachable.', 'error');
      if (btn) { btn.disabled = false; btn.textContent = 'Sign In'; }
    });
}


function scrollToSection(id) {
  showPage('landing');
  setTimeout(() => {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth' });
  }, 100);
}

function sendContactMessage() {
  const nameEl = document.getElementById('contact-name');
  const emailEl = document.getElementById('contact-email');
  const messageEl = document.getElementById('contact-message');
  const btn = document.getElementById('contact-send-btn');
  const feedback = document.getElementById('contact-feedback');

  const name = nameEl ? nameEl.value.trim() : '';
  const email = emailEl ? emailEl.value.trim() : '';
  const message = messageEl ? messageEl.value.trim() : '';

  // Helper to show inline feedback
  function showFeedback(msg, isError) {
    if (!feedback) return;
    feedback.textContent = msg;
    feedback.style.display = 'block';
    if (isError) {
      feedback.style.background = '#fff0f0';
      feedback.style.border = '1px solid #fca5a5';
      feedback.style.color = '#dc2626';
    } else {
      feedback.style.background = '#f0faf4';
      feedback.style.border = '1px solid #6ee7b7';
      feedback.style.color = '#065f46';
    }
  }

  if (feedback) feedback.style.display = 'none';

  if (!name || !email || !message) {
    showFeedback('All fields are required. Please fill in your name, email, and message.', true);
    return;
  }

  if (btn) { btn.disabled = true; btn.textContent = 'Sending…'; }

  fetch(API + '/api/contact', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email, message })
  })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        showFeedback('Message sent! We\'ll get back to you as soon as possible.', false);
        if (nameEl) nameEl.value = '';
        if (emailEl) emailEl.value = '';
        if (messageEl) messageEl.value = '';
      } else {
        showFeedback(data.error || 'Something went wrong. Please try again.', true);
      }
      if (btn) { btn.disabled = false; btn.textContent = 'Send Message'; }
    })
    .catch(() => {
      showFeedback('Network error. Please check your connection and try again.', true);
      if (btn) { btn.disabled = false; btn.textContent = 'Send Message'; }
    });
}

function showStudentView(v, el) {
  document.querySelectorAll('#page-student .dash-content > div').forEach(el => el.style.display = 'none');
  const targetView = document.getElementById('sv-' + v);
  if (targetView) {
    // Messages panel needs flex layout; all others use block
    targetView.style.display = (v === 'messages') ? 'flex' : 'block';
  }
  // Adjust dash-content overflow for messages (full-height, no scroll)
  const dashContent = document.querySelector('#page-student .dash-content');
  if (dashContent) {
    if (v === 'messages') {
      dashContent.style.padding = '0';
      dashContent.style.overflow = 'hidden';
    } else {
      dashContent.style.padding = '';
      dashContent.style.overflow = '';
    }
  }
  document.querySelectorAll('#page-student .sidebar-link').forEach(link => link.classList.remove('active'));
  if (el) {
    el.classList.add('active');
  } else {
    const autoLink = document.querySelector(`#page-student .sidebar-link[onclick*="'${v}'"]`);
    if (autoLink) autoLink.classList.add('active');
  }
  if (v === 'messages') {
    if (!activeConvo) {
      const firstConvo = document.querySelector("#page-student [id^='convo-']");
      if (firstConvo) firstConvo.click();
    } else {
      pollMessagesNow();
    }
    scrollChatBottom();
  }
  if (v === 'profile' && typeof showProfilePopToast === 'function') {
    const pop = document.getElementById('profile-pop-toast');
    if (pop && !sessionStorage.getItem('profile_pop_dismissed')) {
      showProfilePopToast();
    }
  }
  sessionStorage.setItem('activeStudentTab', v);
}


function showCounselorView(v, el) {
  document.querySelectorAll('#page-counselor .dash-content > div').forEach(el => el.style.display = 'none');
  const targetView = document.getElementById('cv-' + v);
  if (targetView) targetView.style.display = 'block';
  document.querySelectorAll('#page-counselor .sidebar-link').forEach(el => el.classList.remove('active'));
  if (el) el.classList.add('active');
  if (v === 'cmessages') {
    if (!activeCConvo) {
      const firstCConvo = document.querySelector("#c-student-list .c-student-item");
      if (firstCConvo) firstCConvo.click();
    } else {
      pollMessagesNow();
    }
    cScrollBottom();
  }
}

function toggleProfileEdit(on) {
  // Toggle view fields (pv-field) and edit fields (pe-field)
  document.querySelectorAll('.pv-field').forEach(el => el.style.display = on ? 'none' : '');
  document.querySelectorAll('.pe-field').forEach(el => {
    el.style.display = on ? (el.id === 'pe-email' ? 'block' : '') : 'none';
  });
  // Sibling cells
  document.querySelectorAll('.pv-sib').forEach(el => el.style.display = on ? 'none' : '');
  document.querySelectorAll('.pe-sib').forEach(el => el.style.display = on ? '' : 'none');
  // Living / childhood checkboxes
  const pvLiving = document.getElementById('pv-living');
  const peLiving = document.getElementById('pe-living');
  const pvChild = document.getElementById('pv-childhood');
  const peChild = document.getElementById('pe-childhood');
  if (pvLiving) pvLiving.style.display = on ? 'none' : 'flex';
  if (peLiving) peLiving.style.display = on ? 'grid' : 'none';
  if (pvChild) pvChild.style.display = on ? 'none' : 'flex';
  if (peChild) peChild.style.display = on ? 'grid' : 'none';
  // Photo label
  const photoLabel = document.getElementById('prof-photo-label');
  if (photoLabel) {
    photoLabel.style.pointerEvents = on ? 'auto' : 'none';
    photoLabel.style.cursor = on ? 'pointer' : 'default';
  }
  // Action bar + edit button
  document.getElementById('prof-action-bar').style.display = on ? 'flex' : 'none';
  const eb2 = document.getElementById('prof-edit-btn2');
  if (eb2) eb2.style.display = on ? 'none' : '';
  document.getElementById('prof-toast').style.display = 'none';
  // Apply company lock based on current employment value
  if (on) {
    const empSel = document.getElementById('pe-employment');
    if (empSel) toggleCompany(empSel.value);
  }
}

function cancelProfileEdit() { toggleProfileEdit(false); syncPvEmpty(); }

function computeGeneralAge(dobVal, ageInput, agePvId) {
  const agePv = agePvId ? document.getElementById(agePvId) : null;
  if (!dobVal) {
    if (ageInput) ageInput.value = '';
    if (agePv) agePv.textContent = '—';
    return;
  }
  const birthDate = new Date(dobVal);
  const today = new Date();
  let age = today.getFullYear() - birthDate.getFullYear();
  const m = today.getMonth() - birthDate.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }
  if (ageInput) ageInput.value = age;
}

function computeAge() {
  const dob = document.getElementById('pe-dob').value;
  const ageInput = document.getElementById('pe-age');
  computeGeneralAge(dob, ageInput, 'pv-age');
}

function computeFamilyAge(prefix) {
  const dob = document.getElementById('pe-' + prefix + '-dob').value;
  const ageInput = document.getElementById('pe-' + prefix + '-age');
  computeGeneralAge(dob, ageInput, 'pv-' + prefix + '-age');
}

function computeSiblingAge(dobInput) {
  const tr = dobInput.closest('tr');
  const ageInput = tr.querySelector('td:nth-child(4) input');
  const dobVal = dobInput.value;
  if (!dobVal) {
    if (ageInput) ageInput.value = '';
    return;
  }
  const birthDate = new Date(dobVal);
  const today = new Date();
  let age = today.getFullYear() - birthDate.getFullYear();
  const m = today.getMonth() - birthDate.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }
  if (ageInput) ageInput.value = age;
}

function addSibling() {
  const tbody = document.getElementById('siblings-body');
  const tr = document.createElement('tr');
  tr.innerHTML =
    '<td><span class="pv-sib" style="display:none">—</span><input class="form-control pe-sib" placeholder="Name" style="min-width:120px"></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><select class="form-control pe-sib"><option>Male</option><option>Female</option></select></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><input class="form-control pe-sib" type="date" onchange="computeSiblingAge(this)" style="min-width:130px"></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><input class="form-control pe-sib" type="number" readonly tabindex="-1" style="width:70px;background:var(--gray-50)"></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><select class="form-control pe-sib"><option>Single</option><option>Married</option><option>Widowed</option></select></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><input class="form-control pe-sib" placeholder="School/Occupation" style="min-width:130px"></td>' +
    '<td><span class="pv-sib" style="display:none">—</span><input class="form-control pe-sib" placeholder="Grade/Year/Company" style="min-width:130px"></td>' +
    '<td class="pe-field"><button class="btn-sm btn-reject" onclick="this.closest(\'tr\').remove()">✕</button></td>';
  tbody.appendChild(tr);
}

function addFamilyMember() {
  // Add hidden row to family-body (used by saveProfile)
  const tbody = document.getElementById('family-body');
  if (tbody) {
    const tr = document.createElement('tr');
    tr.innerHTML =
      '<td><span class="pv-fam" style="display:none">-</span><select class="form-control pe-fam"><option>Father</option><option>Mother</option><option>Spouse</option></select></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Name"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" type="date" onchange="computeSiblingAge(this)"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" type="number" readonly tabindex="-1" style="width:50px;background:var(--gray-50)"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><select class="form-control pe-fam"><option value="">-</option><option>Elementary</option><option>High School</option><option>Vocational</option><option>College</option><option>Post-Graduate</option></select></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Mobile"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Occupation"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Nationality"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Employer"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Business"></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><select class="form-control pe-fam"><option>No</option><option>Yes</option></select></td>' +
      '<td><span class="pv-fam" style="display:none">-</span><input class="form-control pe-fam" placeholder="Income"></td>' +
      '<td class="pe-field"><button class="btn-sm btn-reject" onclick="this.closest(\'tr\').remove()">X</button></td>';
    tbody.appendChild(tr);
  }

  // Add visible card to #family-cards
  const cards = document.getElementById('family-cards');
  if (!cards) return;
  const lbl = 'font-size:.72rem;text-transform:uppercase;color:var(--gray-500);letter-spacing:.05em;display:block;margin-bottom:3px';
  const card = document.createElement('div');
  card.className = 'fam-card';
  card.style.cssText = 'border:1px solid var(--gray-200);border-radius:10px;overflow:hidden;margin-bottom:4px;';
  card.innerHTML =
    '<div style="background:var(--gray-50);border-bottom:1px solid var(--gray-200);padding:10px 16px;display:flex;align-items:center;gap:10px;">' +
      '<select class="form-control pe-fam" style="max-width:120px;font-weight:700;">' +
        '<option>Father</option><option>Mother</option><option>Spouse</option>' +
      '</select>' +
      '<input class="form-control pe-fam" placeholder="Full Name" style="flex:1;">' +
      '<button class="btn-sm btn-reject" onclick="this.closest(\'.fam-card\').remove();" style="display:inline-flex;align-items:center;justify-content:center;padding:4px 8px;flex-shrink:0">X</button>' +
    '</div>' +
    '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px 20px;padding:14px 16px;">' +
      '<div><label style="' + lbl + '">Date of Birth</label><input class="form-control pe-fam" type="date" onchange="computeSiblingAge(this)" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Age</label><input class="form-control pe-fam" type="number" readonly tabindex="-1" style="width:60px;background:var(--gray-50)"></div>' +
      '<div><label style="' + lbl + '">Highest Education</label><select class="form-control pe-fam" style="width:100%"><option value="">-</option><option>Elementary</option><option>High School</option><option>Vocational</option><option>College</option><option>Post-Graduate</option></select></div>' +
      '<div><label style="' + lbl + '">Mobile No.</label><input class="form-control pe-fam" placeholder="Mobile" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Occupation</label><input class="form-control pe-fam" placeholder="Occupation" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Nationality</label><input class="form-control pe-fam" placeholder="Nationality" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Employer / Company</label><input class="form-control pe-fam" placeholder="Employer" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Nature of Business</label><input class="form-control pe-fam" placeholder="Business" style="width:100%"></div>' +
      '<div><label style="' + lbl + '">Is OFW?</label><select class="form-control pe-fam" style="width:100%"><option>No</option><option>Yes</option></select></div>' +
      '<div><label style="' + lbl + '">Monthly Income</label><input class="form-control pe-fam" placeholder="Income" style="width:100%"></div>' +
    '</div>';
  cards.appendChild(card);
}

function toggleCompany(val) {
  const input = document.getElementById('pe-company');
  if (!input) return;
  const disabled = (val === 'No' || val === '');
  input.readOnly = disabled;
  input.style.background = disabled ? 'var(--gray-100)' : '';
  input.style.color = disabled ? 'var(--gray-500)' : '';
  input.style.cursor = disabled ? 'not-allowed' : '';
  if (disabled) input.value = '';
  const wrap = document.getElementById('company-wrap');
  if (wrap) wrap.style.opacity = disabled ? '0.5' : '1';
}

function previewPhoto(input) {
  const file = input.files[0];
  if (!file) return;

  const img = document.getElementById('prof-photo-img');
  const ph = document.getElementById('prof-photo-placeholder');
  const preview = document.getElementById('prof-photo-preview');

  // Show loading state
  if (img) img.style.opacity = '0.5';
  if (ph) {
    ph.style.display = 'flex';
    ph.innerHTML = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation:spin .9s linear infinite"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.73-8.06"/></svg><span style="font-size:.68rem;color:rgba(255,255,255,.8);font-weight:600;text-align:center;line-height:1.3">Uploading...</span>';
  }

  const fd = new FormData();
  fd.append('profile_photo', file);

  fetch((window.BASE_URL || '') + '/student/uploadphoto', {
    method: 'POST',
    body: fd
  })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        // Show new image
        if (img) {
          img.src = data.photo_url;
          img.style.display = 'block';
          img.style.opacity = '1';
        }
        if (ph) ph.style.display = 'none';
        if (preview) {
          preview.style.border = '2px solid var(--gold)';
          preview.style.background = 'transparent';
        }
      } else {
        stNotify('Photo upload failed: ' + (data.error || 'Unknown error'), 'error');
        // Revert loading state
        if (img) img.style.opacity = '1';
        if (ph && (!img || img.style.display === 'none')) {
          ph.innerHTML = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.8)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg><span style="font-size:.68rem;color:rgba(255,255,255,.8);font-weight:600;text-align:center;line-height:1.3">Upload<br>Photo</span>';
        } else if (ph) {
          ph.style.display = 'none';
        }
      }
    })
    .catch(err => {
      console.error('Upload error:', err);
      stNotify('Network error. Check connection.', 'error');
      if (img) img.style.opacity = '1';
      if (ph) ph.style.display = img && img.style.display === 'block' ? 'none' : 'flex';
    });
}

function saveProfile() {
  const reqFields = [
    { id: 'pe-surname', label: 'Surname' },
    { id: 'pe-firstname', label: 'First Name' },
    { id: 'pe-middlename', label: 'Middle Name' },
    { id: 'pe-sid', label: 'Student No.' },
    { id: 'pe-course', label: 'Course' },
    { id: 'pe-year', label: 'Year Level' },
    { id: 'pe-dob', label: 'Date of Birth' },
    { id: 'pe-pob', label: 'Place of Birth' },
    { id: 'pe-nationality', label: 'Nationality' },
    { id: 'pe-address', label: 'Home Address' },
    { id: 'pe-phone', label: 'Contact No.' },
    { id: 'pe-ec-name', label: 'Emergency Contact Name' },
    { id: 'pe-ec-rel', label: 'Emergency Contact Relationship' },
    { id: 'pe-ec-num', label: 'Emergency Contact Number' }
  ];

  // Reset borders
  reqFields.forEach(f => {
    const el = document.getElementById(f.id);
    if (el) el.style.borderColor = '';
  });

  const missing = [];
  let firstMissingEl = null;

  reqFields.forEach(f => {
    const el = document.getElementById(f.id);
    const val = (el ? el.value : '').trim();
    if (!val) {
      missing.push(f.label);
      if (el) {
        el.style.borderColor = '#e03131';
        el.addEventListener('input', () => { el.style.borderColor = ''; }, { once: true });
        el.addEventListener('change', () => { el.style.borderColor = ''; }, { once: true });
        if (!firstMissingEl) firstMissingEl = el;
      }
    }
  });

  if (missing.length > 0) {
    stNotify('Please fill in all required fields: ' + missing.join(', '), 'warn');
    if (firstMissingEl) {
      firstMissingEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
      firstMissingEl.focus();
    }
    return;
  }

  // Collect all form fields into FormData
  const fd = new FormData();
  const textFields = {
    last_name: 'pe-surname', first_name: 'pe-firstname', middle_name: 'pe-middlename',
    student_number: 'pe-sid', course: 'pe-course', year_level: 'pe-year',
    age: 'pe-age',
    gender: 'pe-gender', civil_status: 'pe-civil', blood_type: 'pe-blood',
    number_of_children: 'pe-children', date_of_birth: 'pe-dob',
    place_of_birth: 'pe-pob', nationality: 'pe-nationality',
    address: 'pe-address', religion: 'pe-religion',
    phone: 'pe-phone', language_spoken: 'pe-language',
    employment_status: 'pe-employment', company_name: 'pe-company',
    ec_name: 'pe-ec-name', ec_relationship: 'pe-ec-rel', ec_contact_number: 'pe-ec-num',
    hh_persons: 'pe-hh-persons', hh_family_members: 'pe-hh-members', hh_others: 'pe-hh-others',
    medical_description: 'pe-med-desc', medication_name: 'pe-med-medname',
    medication_dosage: 'pe-med-dosage', medication_frequency: 'pe-med-freq',
    medication_duration: 'pe-med-dur', extra_curricular: 'pe-ed-extra',
    // Guardian & Signature
    guardian_name: 'pe-guard-name', guardian_tel: 'pe-guard-tel', guardian_address: 'pe-guard-addr',
    student_signature: 'pe-sig-student', signature_date: 'pe-sig-date',
  };
  Object.entries(textFields).forEach(([name, id]) => {
    const el = document.getElementById(id);
    if (el) fd.append(name, el.value);
  });

  // Medical selects (Yes/No selects — send their value directly)
  const medMeds = document.getElementById('pe-med-meds');
  if (medMeds) fd.append('taking_medications', medMeds.value === 'Yes' ? '1' : '0');

  // Sought counseling / received therapy — these are <select> elements, not checkboxes
  ['pe-med-counseled', 'pe-med-therapy'].forEach((id, i) => {
    const key = ['sought_counseling', 'received_therapy'][i];
    const el = document.getElementById(id);
    fd.append(key, (el && el.value === 'Yes') ? '1' : '0');
  });

  // Educational background → JSON
  const edLevels = [
    { level: 'Elementary', school: 'pe-ed-elem-school', year: 'pe-ed-elem-year', ach: 'pe-ed-elem-ach' },
    { level: 'Secondary', school: 'pe-ed-sec-school', year: 'pe-ed-sec-year', ach: 'pe-ed-sec-ach' },
    { level: 'Senior HS', school: 'pe-ed-shs-school', year: 'pe-ed-shs-year', ach: 'pe-ed-shs-ach' },
    { level: 'Other', school: 'pe-ed-oth-school', year: 'pe-ed-oth-year', ach: 'pe-ed-oth-ach' },
  ];
  const edBg = edLevels.map(r => ({
    level: r.level,
    school: (document.getElementById(r.school) || {}).value || '',
    year: (document.getElementById(r.year) || {}).value || '',
    achievements: (document.getElementById(r.ach) || {}).value || '',
  }));
  fd.append('educational_background', JSON.stringify(edBg));

  // Family Members (Parents/Spouse) → JSON
  const famRows = document.querySelectorAll('#family-body tr');
  const familyMembers = [];
  famRows.forEach(row => {
    const inputs = row.querySelectorAll('.pe-fam');
    // We expect 12 inputs based on our new table columns
    if (inputs.length >= 11) {
      const name = (inputs[1]?.value || '').trim();
      if (!name) return; // skip if no name
      familyMembers.push({
        relationship: inputs[0]?.value || '',
        name: name,
        dob: inputs[2]?.value || '',
        // skip age at 3 (readonly)
        educ: inputs[4]?.value || '',
        mobile: inputs[5]?.value || '',
        occ: inputs[6]?.value || '',
        nat: inputs[7]?.value || '',
        emp: inputs[8]?.value || '',
        biz: inputs[9]?.value || '',
        is_ofw: (inputs[10]?.value || '') === 'Yes' ? '1' : '0',
        income: inputs[11]?.value || ''
      });
    }
  });
  fd.append('parents_spouse', JSON.stringify(familyMembers));

  // Siblings → JSON from table rows
  // Column order: 0=name, 1=sex, 2=dob, 3=age(readonly), 4=civil_status, 5=school, 6=grade
  const sibRows = document.querySelectorAll('#siblings-body tr');
  const siblings = [];
  sibRows.forEach(row => {
    const inputs = row.querySelectorAll('.pe-sib');
    if (inputs.length >= 5) {
      const name = (inputs[0]?.value || '').trim();
      if (!name) return; // skip blank rows
      siblings.push({
        name: name,
        sex: inputs[1]?.value || '',
        dob: inputs[2]?.value || '',
        // inputs[3] is auto-computed age — skip
        civil_status: inputs[4]?.value || '',
        school: inputs[5]?.value || '',
        grade: inputs[6]?.value || '',
      });
    }
  });
  fd.append('siblings', JSON.stringify(siblings));



  // Profile Photo upload is now handled asynchronously by previewPhoto.
  // We no longer append it here to avoid duplicate uploads.

  // Living arrangement checkboxes (joined by comma)
  const livingChecked = Array.from(document.querySelectorAll('#pe-living input:checked'))
    .map(cb => cb.parentElement.textContent.trim());
  if (livingChecked.length) fd.append('living_arrangement', livingChecked.join(','));

  // Childhood experiences checkboxes
  const childhoodChecked = Array.from(document.querySelectorAll('#pe-childhood input:checked'))
    .map(cb => cb.parentElement.textContent.trim());
  if (childhoodChecked.length) fd.append('childhood_experiences', childhoodChecked.join(','));

  // Show saving state
  const saveBtn = document.querySelector('#prof-action-bar button[onclick="saveProfile()"]');
  if (saveBtn) { saveBtn.disabled = true; saveBtn.textContent = 'Saving…'; }

  fetch((window.BASE_URL || '') + '/student/saveprofile', {
    method: 'POST',
    body: fd,
  })
    .then(r => r.json())
    .then(data => {
      if (!data.ok) {
        stNotify('Save failed: ' + (data.error || 'Unknown error'), 'error');
        if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
        return;
      }

      // ── Update the DOM (same as before) ──
      const mid = document.getElementById('pe-middlename').value.trim();
      const course = document.getElementById('pe-course').value;
      const year = document.getElementById('pe-year').value;
      const phone = document.getElementById('pe-phone').value.trim();

      const map = [
        ['pe-surname', 'pv-surname'], ['pe-firstname', 'pv-firstname'], ['pe-middlename', 'pv-middlename'],
        ['pe-sid', 'pv-sid'], ['pe-age', 'pv-age'], ['pe-gender', 'pv-gender'], ['pe-civil', 'pv-civil'],
        ['pe-course', 'pv-course'], ['pe-year', 'pv-year'], ['pe-blood', 'pv-blood'], ['pe-children', 'pv-children'],
        ['pe-pob', 'pv-pob'], ['pe-nationality', 'pv-nationality'], ['pe-address', 'pv-address'],
        ['pe-religion', 'pv-religion'], ['pe-phone', 'pv-phone'], ['pe-language', 'pv-language'],
        ['pe-employment', 'pv-employment'], ['pe-company', 'pv-company'],
        ['pe-ec-name', 'pv-ec-name'], ['pe-ec-rel', 'pv-ec-rel'], ['pe-ec-num', 'pv-ec-num'],
        ['pe-fd-name', 'pv-fd-name'], ['pe-fd-age', 'pv-fd-age'], ['pe-fd-educ', 'pv-fd-educ'],
        ['pe-fd-mobile', 'pv-fd-mobile'], ['pe-fd-occ', 'pv-fd-occ'], ['pe-fd-nat', 'pv-fd-nat'],
        ['pe-fd-emp', 'pv-fd-emp'], ['pe-fd-biz', 'pv-fd-biz'], ['pe-fd-ofw', 'pv-fd-ofw'], ['pe-fd-income', 'pv-fd-income'],
        ['pe-fm-name', 'pv-fm-name'], ['pe-fm-age', 'pv-fm-age'], ['pe-fm-educ', 'pv-fm-educ'],
        ['pe-fm-mobile', 'pv-fm-mobile'], ['pe-fm-occ', 'pv-fm-occ'], ['pe-fm-nat', 'pv-fm-nat'],
        ['pe-fm-emp', 'pv-fm-emp'], ['pe-fm-biz', 'pv-fm-biz'], ['pe-fm-ofw', 'pv-fm-ofw'], ['pe-fm-income', 'pv-fm-income'],
        ['pe-fs-name', 'pv-fs-name'], ['pe-fs-age', 'pv-fs-age'], ['pe-fs-educ', 'pv-fs-educ'],
        ['pe-fs-mobile', 'pv-fs-mobile'], ['pe-fs-occ', 'pv-fs-occ'], ['pe-fs-nat', 'pv-fs-nat'],
        ['pe-fs-emp', 'pv-fs-emp'], ['pe-fs-biz', 'pv-fs-biz'], ['pe-fs-ofw', 'pv-fs-ofw'], ['pe-fs-income', 'pv-fs-income'],
        ['pe-guard-name', 'pv-guard-name'], ['pe-guard-tel', 'pv-guard-tel'], ['pe-guard-addr', 'pv-guard-addr'],
        ['pe-hh-persons', 'pv-hh-persons'], ['pe-hh-members', 'pv-hh-members'], ['pe-hh-others', 'pv-hh-others'],
        ['pe-med-desc', 'pv-med-desc'], ['pe-med-medname', 'pv-med-medname'],
        ['pe-med-dosage', 'pv-med-dosage'], ['pe-med-freq', 'pv-med-freq'], ['pe-med-dur', 'pv-med-dur'],
        ['pe-sig-student', 'pv-sig-student'], ['pe-sig-date', 'pv-sig-date'],
      ];
      map.forEach(([peId, pvId]) => {
        const pe = document.getElementById(peId);
        const pv = document.getElementById(pvId);
        if (pe && pv) {
          if (pe.tagName === 'SELECT') {
            pv.textContent = pe.options[pe.selectedIndex].text || '—';
          } else {
            pv.textContent = pe.value.trim() || '—';
          }
        }
      });

      // DOB format
      const dob = document.getElementById('pe-dob').value;
      if (dob) {
        const d = new Date(dob + 'T00:00:00');
        document.getElementById('pv-dob').textContent = d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
      }

      // Family DOBs
      ['fd', 'fm', 'fs'].forEach(px => {
        const dobEl = document.getElementById('pe-' + px + '-dob');
        const pvEl = document.getElementById('pv-' + px + '-dob');
        if (dobEl && pvEl && dobEl.value) {
          const d = new Date(dobEl.value + 'T00:00:00');
          pvEl.textContent = d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }
      });

      // Living arrangement badges
      const pvLiving = document.getElementById('pv-living');
      if (pvLiving) {
        pvLiving.innerHTML = livingChecked.length
          ? livingChecked.map(c => `<span class="badge badge-approved" style="margin:2px">${c}</span>`).join('')
          : '<span style="font-size:.85rem;color:var(--gray-500)">None selected</span>';
      }

      // Childhood badges
      const pvChild = document.getElementById('pv-childhood');
      if (pvChild) {
        pvChild.innerHTML = childhoodChecked.length
          ? childhoodChecked.map(c => `<span class="badge badge-pending" style="margin:2px">${c}</span>`).join('')
          : '<span style="font-size:.85rem;color:var(--gray-500)">None indicated</span>';
      }

      // Banner update
      document.getElementById('prof-name-display').textContent = surname + ', ' + fname + (mid ? ' ' + mid[0] + '.' : '');
      const progLine = [course, year].filter(Boolean).join(' · ');
      document.getElementById('prof-program-display').textContent = progLine || 'Program not set';
      document.getElementById('prof-phone-display').textContent = phone || '—';
      document.getElementById('prof-id-display').textContent = sid;

      toggleProfileEdit(false);
      syncPvEmpty();

      if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
      const toast = document.getElementById('prof-toast');
      if (toast) toast.style.display = 'block';
      window.location.reload();

    })
    .catch(err => {
      console.error('Save error:', err);
      stNotify('Network error. Please check your connection and try again.', 'error');
      if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
    });
}

function submitProfileForReview() {
  const reqFields = [
    { id: 'pe-surname', pv: 'pv-surname', label: 'Surname' },
    { id: 'pe-firstname', pv: 'pv-firstname', label: 'First Name' },
    { id: 'pe-middlename', pv: 'pv-middlename', label: 'Middle Name' },
    { id: 'pe-sid', pv: 'pv-sid', label: 'Student No.' },
    { id: 'pe-course', pv: 'pv-course', label: 'Course' },
    { id: 'pe-year', pv: 'pv-year', label: 'Year Level' },
    { id: 'pe-dob', pv: 'pv-dob', label: 'Date of Birth' },
    { id: 'pe-pob', pv: 'pv-pob', label: 'Place of Birth' },
    { id: 'pe-nationality', pv: 'pv-nationality', label: 'Nationality' },
    { id: 'pe-address', pv: 'pv-address', label: 'Home Address' },
    { id: 'pe-phone', pv: 'pv-phone', label: 'Contact No.' },
    { id: 'pe-ec-name', pv: 'pv-ec-name', label: 'Emergency Contact Name' },
    { id: 'pe-ec-rel', pv: 'pv-ec-rel', label: 'Emergency Contact Relationship' },
    { id: 'pe-ec-num', pv: 'pv-ec-num', label: 'Emergency Contact Number' }
  ];

  const getVal = (peId, pvId) => {
    const pe = document.getElementById(peId);
    if (pe && pe.value && pe.value.trim() !== '') return pe.value.trim();
    const pv = document.getElementById(pvId);
    if (pv && pv.textContent) {
      const t = pv.textContent.trim();
      if (t !== '—' && t !== '') return t;
    }
    return '';
  };

  // Reset borders
  reqFields.forEach(f => {
    const el = document.getElementById(f.id);
    if (el) el.style.borderColor = '';
  });

  const missing = [];
  let firstMissingEl = null;

  reqFields.forEach(f => {
    const val = getVal(f.id, f.pv);
    if (!val) {
      missing.push(f.label);
      const el = document.getElementById(f.id);
      if (el) {
        el.style.borderColor = '#e03131';
        el.addEventListener('input', () => { el.style.borderColor = ''; }, { once: true });
        el.addEventListener('change', () => { el.style.borderColor = ''; }, { once: true });
        if (!firstMissingEl) firstMissingEl = el;
      }
    }
  });

  if (missing.length > 0) {
    if (typeof toggleProfileEdit === 'function') {
      toggleProfileEdit(true);
    }
    stNotify('Your profile is still incomplete. Please fill in all required fields (' + missing.join(', ') + ') before submitting.', 'warn');
    if (firstMissingEl) {
      setTimeout(() => {
        firstMissingEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstMissingEl.focus();
      }, 100);
    }
    return;
  }

  // Use the stConfirm modal if available, otherwise use a simple flow
  const doSubmit = () => {
    // Disable the submit button
    const btn = document.getElementById('prof-submit-btn') || document.getElementById('prof-resubmit-btn');
    if (btn) { btn.disabled = true; btn.style.opacity = '0.6'; btn.style.cursor = 'wait'; }

    fetch((window.BASE_URL || '') + '/student/submitprofile', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({})
    })
      .then(r => r.json())
      .then(data => {
        if (data.ok) {
          window.location.reload();
        } else {
          stNotify(data.error || 'Failed to submit profile.', 'error');
          if (btn) { btn.disabled = false; btn.style.opacity = '1'; btn.style.cursor = 'pointer'; }
        }
      })
      .catch(() => {
        stNotify('Network error. Please check your connection.', 'error');
        if (btn) { btn.disabled = false; btn.style.opacity = '1'; btn.style.cursor = 'pointer'; }
      });
  };

  // Show confirmation modal
  if (typeof stConfirm === 'function') {
    stConfirm('Are you sure you want to submit your profile for counselor review? Please make sure all your information is correct before submitting.', doSubmit);
  } else {
    // Fallback: use the stNotify-based approach with custom confirm
    const modal = document.getElementById('st-notify-modal');
    const icon = document.getElementById('st-notify-icon');
    const title = document.getElementById('st-notify-title');
    const msg = document.getElementById('st-notify-msg');

    icon.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
    title.textContent = 'Submit Profile?';
    title.style.color = '#e67e22';
    msg.textContent = 'Are you sure you want to submit your profile for counselor review? Please make sure all your information is correct.';

    // Replace the OK button temporarily with Confirm/Cancel
    const btnArea = modal.querySelector('div > div');
    const existingBtn = btnArea.querySelector('button');
    const origHTML = existingBtn.outerHTML;
    existingBtn.outerHTML = `
      <div style="display:flex;gap:10px;justify-content:center">
        <button onclick="document.getElementById('st-notify-modal').style.display='none';"
          style="padding:10px 28px;background:var(--gray-200);border:none;border-radius:8px;cursor:pointer;font-weight:600;color:var(--gray-700);font-size:.9rem">Cancel</button>
        <button id="st-confirm-yes-btn" onclick="document.getElementById('st-notify-modal').style.display='none'; window._stConfirmAction && window._stConfirmAction();"
          style="padding:10px 28px;background:var(--green);border:none;border-radius:8px;cursor:pointer;font-weight:600;color:#fff;font-size:.9rem">Yes, Submit</button>
      </div>`;
    window._stConfirmAction = () => {
      // Restore original button
      const confirmDiv = btnArea.querySelector('div:last-child');
      if (confirmDiv) confirmDiv.outerHTML = origHTML;
      window._stConfirmAction = null;
      doSubmit();
    };
    modal.style.display = 'flex';

    // If user closes without confirming, restore the button
    const observer = new MutationObserver(() => {
      if (modal.style.display === 'none') {
        const confirmDiv = btnArea.querySelector('div:last-child');
        if (confirmDiv && confirmDiv.querySelector('#st-confirm-yes-btn')) {
          confirmDiv.outerHTML = origHTML;
        }
        window._stConfirmAction = null;
        observer.disconnect();
      }
    });
    observer.observe(modal, { attributes: true, attributeFilter: ['style'] });
  }
}

function maskEmail(email) {
  if (!email || !email.includes('@')) return email;
  const [user, domain] = email.split('@');
  const maskedUser = user.length > 3 ? user.substring(0, 3) + '****' : user + '****';
  return maskedUser + '@' + domain;
}

// ── Password strength checker for registration ──────────────────────────
function checkRegPasswordStrength(pass) {
  const meterEl = document.getElementById('reg-pass-strength');
  const barEl   = document.getElementById('reg-strength-bar');
  const labelEl = document.getElementById('reg-strength-label');
  if (!meterEl || !barEl || !labelEl) return;

  if (!pass) { meterEl.style.display = 'none'; return; }
  meterEl.style.display = 'block';

  const hasLen     = pass.length >= 8;
  const hasUpper   = /[A-Z]/.test(pass);
  const hasNumber  = /[0-9]/.test(pass);
  const hasSpecial = /[^A-Za-z0-9]/.test(pass);
  const hasLong    = pass.length >= 12;

  // Update requirement items
  const reqMap = {
    'req-length':  hasLen,
    'req-upper':   hasUpper,
    'req-number':  hasNumber,
    'req-special': hasSpecial,
  };
  Object.entries(reqMap).forEach(([id, met]) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.color = met ? '#16a34a' : 'var(--gray-400)';
    el.querySelector('span').textContent = met ? '✓' : '●';
    el.style.fontWeight = met ? '600' : '400';
  });

  // Compute score
  let score = 0;
  if (hasLen)     score++;
  if (hasLong)    score++;
  if (hasUpper)   score++;
  if (hasNumber)  score++;
  if (hasSpecial) score++;

  const levels = [
    { label: 'Very Weak', color: '#ef4444', pct: '15%' },
    { label: 'Weak',      color: '#f97316', pct: '30%' },
    { label: 'Fair',      color: '#eab308', pct: '55%' },
    { label: 'Good',      color: '#22c55e', pct: '75%' },
    { label: 'Strong',    color: '#16a34a', pct: '100%' },
  ];
  const lvl = levels[Math.min(score, 4)];
  barEl.style.width      = lvl.pct;
  barEl.style.background = lvl.color;
  labelEl.textContent    = lvl.label;
  labelEl.style.color    = lvl.color;
}

function goToOTP() {
  const email = document.getElementById('reg-email').value.trim();
  const fname = document.getElementById('reg-fname').value.trim();
  const lname = document.getElementById('reg-lname').value.trim();
  const pass = document.getElementById('reg-pass').value;
  const pass2 = document.getElementById('reg-pass2').value;
  const errEl = document.getElementById('reg-error');
  const btn = document.getElementById('reg-btn');

  if (errEl) errEl.style.display = 'none';

  if (!fname || !lname || !email || !pass) {
    if (errEl) { errEl.textContent = 'All fields are required.'; errEl.style.display = 'block'; } return;
  }
  if (!email.endsWith('@kld.edu.ph')) {
    if (errEl) { errEl.textContent = 'Please use your KLD school email (@kld.edu.ph).'; errEl.style.display = 'block'; } return;
  }
  if (pass.length < 8) {
    if (errEl) { errEl.textContent = 'Password must be at least 8 characters.'; errEl.style.display = 'block'; } return;
  }
  if (!/[A-Z]/.test(pass)) {
    if (errEl) { errEl.textContent = 'Password must contain at least one uppercase letter.'; errEl.style.display = 'block'; } return;
  }
  if (!/[0-9]/.test(pass)) {
    if (errEl) { errEl.textContent = 'Password must contain at least one number.'; errEl.style.display = 'block'; } return;
  }
  if (!/[^A-Za-z0-9]/.test(pass)) {
    if (errEl) { errEl.textContent = 'Password must contain at least one special character (e.g. @, #, !).'; errEl.style.display = 'block'; } return;
  }
  if (pass !== pass2) {
    if (errEl) { errEl.textContent = 'Passwords do not match.'; errEl.style.display = 'block'; } return;
  }

  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Sending OTP...';
  }

  fetch(API + '/api/register', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ first_name: fname, last_name: lname, email, password: pass, password2: pass2 })
  })
    .then(async r => {
      let data;
      try {
        data = await r.json();
      } catch (_) {
        throw new Error('Server returned an invalid response.');
      }
      return data;
    })
    .then(data => {
      if (data.ok) {
        const displayEl = document.getElementById('otp-email-display');
        if (displayEl) {
          displayEl.textContent = maskEmail(email);
          displayEl.dataset.email = email; // Store original for internal use
        }
        document.getElementById('reg-step-1').style.display = 'none';
        document.getElementById('reg-step-2').style.display = 'block';
        document.querySelectorAll('.otp-box').forEach(b => b.value = '');
        const firstBox = document.querySelectorAll('.otp-box')[0];
        if (firstBox) firstBox.focus();
        const otpErr = document.getElementById('otp-error');
        if (otpErr) otpErr.style.display = 'none';
        // Dev fallback: show OTP if email couldn't be sent
        if (data.otp_dev) {
          setTimeout(() => alert('[DEV OTP] Code: ' + data.otp_dev), 400);
        }
      } else {
        if (errEl) { errEl.textContent = data.error || 'Registration failed.'; errEl.style.display = 'block'; }
      }
      if (btn) {
        btn.disabled = false;
        btn.textContent = 'Continue — Verify Email';
      }
    })
    .catch(err => {
      console.error('Register error:', err);
      if (errEl) { errEl.textContent = 'Network error. Please try again.'; errEl.style.display = 'block'; }
      if (btn) {
        btn.disabled = false;
        btn.textContent = 'Continue — Verify Email';
      }
    });
}


function otpNext(input, idx) {
  input.value = input.value.replace(/[^0-9]/g, '');
  if (input.value && idx < 6) {
    const boxes = document.querySelectorAll('.otp-box');
    if (boxes[idx]) boxes[idx].focus();
  }
}

function verifyOTP() {
  const boxes = document.querySelectorAll('.otp-box');
  const otp = Array.from(boxes).map(b => b.value).join('');
  const errEl = document.getElementById('otp-error');
  const btn = document.getElementById('otp-verify-btn');

  if (otp.length < 6) {
    if (errEl) { errEl.textContent = 'Please enter the full 6-digit code.'; errEl.style.display = 'block'; }
    return;
  }
  if (errEl) errEl.style.display = 'none';
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Verifying...';
  }

  fetch(API + '/api/verifyotp', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ otp })
  })
    .then(async r => {
      let data;
      try {
        data = await r.json();
      } catch (_) {
        throw new Error('Server returned an invalid response.');
      }
      return data;
    })
    .then(data => {
      if (data.ok) {
        const registeredEmail = data.email || (document.getElementById('reg-email') ? document.getElementById('reg-email').value.trim() : '');
        
        // Reset registration fields
        if (document.getElementById('reg-fname')) document.getElementById('reg-fname').value = '';
        if (document.getElementById('reg-lname')) document.getElementById('reg-lname').value = '';
        if (document.getElementById('reg-email')) document.getElementById('reg-email').value = '';
        if (document.getElementById('reg-pass')) document.getElementById('reg-pass').value = '';
        if (document.getElementById('reg-pass2')) document.getElementById('reg-pass2').value = '';
        document.querySelectorAll('.otp-box').forEach(b => b.value = '');
        if (errEl) errEl.style.display = 'none';

        // Reset step
        document.getElementById('reg-step-2').style.display = 'none';
        document.getElementById('reg-step-1').style.display = 'block';

        // Switch to Login tab
        switchTab('login');

        // Pre-fill email in login form
        const loginEmail = document.getElementById('login-email');
        if (loginEmail && registeredEmail) {
          loginEmail.value = registeredEmail;
        }

        // Show success confirmation notice
        showLoginNotice(data.message || 'Account created successfully. You can now log in.', 'success');

        // Focus password field
        const loginPass = document.getElementById('login-password');
        if (loginPass) setTimeout(() => loginPass.focus(), 150);
      } else {
        if (errEl) { errEl.textContent = data.error || 'Incorrect or expired OTP. Please try again.'; errEl.style.display = 'block'; }
      }
      if (btn) {
        btn.disabled = false;
        btn.textContent = 'Verify & Create Account';
      }
    })
    .catch(err => {
      console.error('Verify OTP error:', err);
      if (errEl) { errEl.textContent = 'Network error. Please try again.'; errEl.style.display = 'block'; }
      if (btn) {
        btn.disabled = false;
        btn.textContent = 'Verify & Create Account';
      }
    });
}


function resendOTP(btn) {
  const errEl = document.getElementById('otp-error');
  if (errEl) errEl.style.display = 'none';
  if (btn) {
    btn.style.pointerEvents = 'none';
    btn.textContent = 'Sending...';
  }

  fetch(API + '/api/resendotp', { method: 'POST' })
    .then(async r => {
      let data;
      try {
        data = await r.json();
      } catch (_) {
        throw new Error('Server returned an invalid response.');
      }
      return data;
    })
    .then(data => {
      document.querySelectorAll('.otp-box').forEach(b => b.value = '');
      if (errEl) errEl.style.display = 'none';
      const firstBox = document.querySelectorAll('.otp-box')[0];
      if (firstBox) firstBox.focus();
      if (btn) { btn.textContent = 'Sent!'; btn.style.color = 'var(--green)'; }
      setTimeout(() => { if (btn) { btn.textContent = 'Resend OTP'; btn.style.color = ''; btn.style.pointerEvents = ''; } }, 3000);
      if (data.otp_dev) setTimeout(() => alert('[DEV OTP] ' + data.otp_dev), 400);
    })
    .catch(err => {
      console.error('Resend OTP error:', err);
      if (errEl) { errEl.textContent = 'Network error. Please try again.'; errEl.style.display = 'block'; }
      if (btn) { btn.textContent = 'Resend OTP'; btn.style.pointerEvents = ''; }
    });
}


function backToStep1() {
  document.getElementById('reg-step-2').style.display = 'none';
  document.getElementById('reg-step-1').style.display = 'block';
}

/* ── RESET PASSWORD ── */
function updateResetProgress(step) {
  for (let i = 1; i <= 3; i++) {
    document.getElementById('rbar-' + i).style.background = i <= step ? 'var(--green)' : 'var(--gray-200)';
  }
}

function openResetModal() {
  closeModal();
  ['reset-step-1', 'reset-step-2', 'reset-step-3', 'reset-step-4'].forEach((id, i) => {
    document.getElementById(id).style.display = i === 0 ? 'block' : 'none';
  });
  document.getElementById('reset-email').value = '';
  document.getElementById('rotp-error').style.display = 'none';
  updateResetProgress(1);
  document.getElementById('resetModal').classList.add('open');
}

function closeResetModal() {
  document.getElementById('resetModal').classList.remove('open');
}

function closeResetOnOverlay(e) {
  if (e.target === document.getElementById('resetModal')) closeResetModal();
}

function resetSendOTP() {
  const email = document.getElementById('reset-email').value.trim();
  const errEl = document.getElementById('reset-step1-error');
  const btn = document.getElementById('reset-send-btn');
  const spinner = document.getElementById('reset-send-spinner');
  const label = document.getElementById('reset-send-label');

  if (!email) {
    if (errEl) { errEl.textContent = 'Please enter your school email.'; errEl.style.display = 'block'; } return;
  }
  if (!email.endsWith('@kld.edu.ph')) {
    if (errEl) { errEl.textContent = 'Please enter a valid KLD school email (@kld.edu.ph).'; errEl.style.display = 'block'; } return;
  }
  if (errEl) errEl.style.display = 'none';

  // Show loading state
  if (btn) { btn.disabled = true; }
  if (spinner) spinner.style.display = 'inline-block';
  if (label) label.textContent = 'Sending OTP…';

  fetch(API + '/api/resetrequest', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email })
  })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        const displayEl = document.getElementById('reset-email-display');
        displayEl.textContent = maskEmail(email);
        displayEl.dataset.email = email; // Store original for internal use
        document.querySelectorAll('.rotp-box').forEach(b => b.value = '');
        document.getElementById('rotp-error').style.display = 'none';
        document.getElementById('reset-step-1').style.display = 'none';
        document.getElementById('reset-step-2').style.display = 'block';
        updateResetProgress(2);
        setTimeout(() => document.querySelectorAll('.rotp-box')[0].focus(), 100);
        if (data.otp_dev) setTimeout(() => alert('[DEV OTP] ' + data.otp_dev), 400);
      } else {
        if (errEl) { errEl.textContent = data.error || 'Error sending OTP.'; errEl.style.display = 'block'; }
        // Restore button
        if (btn) btn.disabled = false;
        if (spinner) spinner.style.display = 'none';
        if (label) label.textContent = 'Send OTP to Email';
      }
    })
    .catch(() => {
      if (errEl) { errEl.textContent = 'Network error. Please try again.'; errEl.style.display = 'block'; }
      if (btn) btn.disabled = false;
      if (spinner) spinner.style.display = 'none';
      if (label) label.textContent = 'Send OTP to Email';
    });
}


function rotpNext(input, idx) {
  input.value = input.value.replace(/[^0-9]/g, '');
  if (input.value && idx < 6) {
    document.querySelectorAll('.rotp-box')[idx].focus();
  }
}

function resetVerifyOTP() {
  const otp = Array.from(document.querySelectorAll('.rotp-box')).map(b => b.value).join('');
  const errEl = document.getElementById('rotp-error');
  const btn = document.querySelector('#reset-step-2 button.btn-full');
  if (otp.length < 6) { if (errEl) { errEl.textContent = 'Please enter the full 6-digit code.'; errEl.style.display = 'block'; } return; }
  if (errEl) errEl.style.display = 'none';
  if (btn) { btn.disabled = true; btn.textContent = 'Verifying…'; }
  fetch(API + '/api/resetverify', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ otp })
  })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        if (errEl) errEl.style.display = 'none';
        document.getElementById('reset-step-2').style.display = 'none';
        document.getElementById('reset-step-3').style.display = 'block';
        document.getElementById('reset-newpass').value = '';
        document.getElementById('reset-newpass2').value = '';
        document.getElementById('reset-pass-error').style.display = 'none';
        document.getElementById('reset-pass-strength').style.display = 'none';
        // Reset show-password checkbox
        const showPassCb = document.getElementById('reset-show-pass');
        if (showPassCb) {
          showPassCb.checked = false;
          document.getElementById('reset-newpass').type = 'password';
          document.getElementById('reset-newpass2').type = 'password';
        }
        updateResetProgress(3);
        document.getElementById('reset-newpass').oninput = checkResetStrength;
      } else {
        if (errEl) { errEl.textContent = data.error || 'Incorrect OTP.'; errEl.style.display = 'block'; }
        if (btn) { btn.disabled = false; btn.textContent = 'Verify Code'; }
      }
    })
    .catch(() => {
      if (errEl) { errEl.textContent = 'Network error.'; errEl.style.display = 'block'; }
      if (btn) { btn.disabled = false; btn.textContent = 'Verify Code'; }
    });
}


function checkResetStrength() {
  const val = document.getElementById('reset-newpass').value;
  const wrap = document.getElementById('reset-pass-strength');
  const bar = document.getElementById('reset-strength-bar');
  const lbl = document.getElementById('reset-strength-label');
  if (!val) { wrap.style.display = 'none'; return; }
  wrap.style.display = 'block';
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const lvls = [
    { w: '25%', bg: 'var(--danger)', label: 'Weak', color: 'var(--danger)' },
    { w: '50%', bg: 'var(--warning)', label: 'Fair', color: 'var(--warning)' },
    { w: '75%', bg: 'var(--gold)', label: 'Good', color: 'var(--gold-dark)' },
    { w: '100%', bg: 'var(--green)', label: 'Strong', color: 'var(--green)' },
  ];
  const lvl = lvls[Math.max(score - 1, 0)];
  bar.style.width = lvl.w; bar.style.background = lvl.bg;
  lbl.textContent = lvl.label; lbl.style.color = lvl.color;
}

function resetResendOTP(btn) {
  const email = document.getElementById('reset-email-display').dataset.email;
  if (!email) return;

  fetch(API + '/api/resetrequest', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email: email })
  })
    .then(r => r.json())
    .then(data => {
      document.querySelectorAll('.rotp-box').forEach(b => b.value = '');
      document.getElementById('rotp-error').style.display = 'none';
      document.querySelectorAll('.rotp-box')[0].focus();
      if (btn) { btn.textContent = 'Sent!'; btn.style.color = 'var(--green)'; }
      setTimeout(() => { if (btn) { btn.textContent = 'Resend OTP'; btn.style.color = ''; } }, 3000);
      if (data.otp_dev) setTimeout(() => alert('[DEV OTP] ' + data.otp_dev), 400);
    });
}


function resetGoBack(toStep) {
  ['reset-step-1', 'reset-step-2', 'reset-step-3', 'reset-step-4'].forEach(id => {
    document.getElementById(id).style.display = 'none';
  });
  document.getElementById('reset-step-' + toStep).style.display = 'block';
  updateResetProgress(toStep);
}

function resetChangePassword() {
  const np = document.getElementById('reset-newpass').value;
  const np2 = document.getElementById('reset-newpass2').value;
  const err = document.getElementById('reset-pass-error');
  const btn = document.querySelector('#reset-step-3 button.btn-full');
  if (np.length < 8) { err.textContent = 'Password must be at least 8 characters.'; err.style.display = 'block'; return; }
  if (np !== np2) { err.textContent = 'Passwords do not match.'; err.style.display = 'block'; return; }
  err.style.display = 'none';
  if (btn) { btn.disabled = true; btn.textContent = 'Updating Password…'; }
  fetch(API + '/api/resetpassword', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ password: np, password2: np2 })
  })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        ['reset-step-1', 'reset-step-2', 'reset-step-3'].forEach(id => document.getElementById(id).style.display = 'none');
        document.getElementById('reset-step-4').style.display = 'block';
        for (let i = 1; i <= 3; i++) document.getElementById('rbar-' + i).style.background = 'var(--green)';
      } else {
        err.textContent = data.error || 'Error updating password.'; err.style.display = 'block';
        if (btn) { btn.disabled = false; btn.textContent = 'Change Password'; }
      }
    })
    .catch(() => {
      err.textContent = 'Network error. Please try again.'; err.style.display = 'block';
      if (btn) { btn.disabled = false; btn.textContent = 'Change Password'; }
    });
}


/* ═══════════════════════════════════════════════════════════════════
   LIVE MESSAGING ENGINE (MESSENGER-STYLE REAL-TIME AUTO-UPDATES)
   ═══════════════════════════════════════════════════════════════════ */

let activeConvo = null;       // Student portal: active counselor ID
let activeCConvo = null;      // Counselor portal: active student ID
let globalMessagePoller = null;
let isPollingActive = false;

// Web Audio API synthesizer for gentle Messenger pop/chime sound
function playMessageChime() {
  try {
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sine';
    const now = ctx.currentTime;
    osc.frequency.setValueAtTime(587.33, now); // D5
    osc.frequency.setValueAtTime(880, now + 0.08); // A5
    gain.gain.setValueAtTime(0.12, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.32);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start(now);
    osc.stop(now + 0.32);
  } catch (e) {
    // Fail silently if browser policy blocks autoplay before interaction
  }
}

function escapeChatHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function getActiveChatContext() {
  const isStudentPortal = !!document.getElementById('page-student');
  const isCounselorPortal = !!document.getElementById('page-counselor');

  if (isStudentPortal) {
    const svMessages = document.getElementById('sv-messages');
    const isMessagesOpen = svMessages && svMessages.style.display !== 'none' && getComputedStyle(svMessages).display !== 'none';
    return {
      portal: 'student',
      containerId: 'chat-messages',
      anchorId: 'chat-bottom',
      partnerId: activeConvo,
      isViewOpen: isMessagesOpen
    };
  } else if (isCounselorPortal) {
    const cvMessages = document.getElementById('cv-cmessages');
    const isMessagesOpen = cvMessages && cvMessages.style.display !== 'none' && getComputedStyle(cvMessages).display !== 'none';
    return {
      portal: 'counselor',
      containerId: 'c-chat-messages',
      anchorId: 'c-chat-bottom',
      partnerId: activeCConvo,
      isViewOpen: isMessagesOpen
    };
  }
  return { portal: null, partnerId: null, isViewOpen: false };
}

function createBubbleElement(m, isMe, initials, nameStr) {
  const bubble = document.createElement('div');
  bubble.dataset.msgId = String(m.id || '');
  const time = m.sent_at
    ? new Date(m.sent_at).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' })
    : new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

  if (isMe) {
    bubble.style.cssText = 'display:flex;gap:10px;align-items:flex-end;max-width:75%;align-self:flex-end;flex-direction:row-reverse;margin-bottom:14px;';
    bubble.innerHTML =
      '<div style="width:30px;height:30px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.7rem;color:var(--green-dark);flex-shrink:0">ME</div>' +
      '<div><div style="font-size:.72rem;color:var(--gray-400);margin-bottom:3px;text-align:right">You</div>' +
      '<div style="background:var(--green);padding:10px 14px;border-radius:16px 16px 4px 16px;font-size:.87rem;color:#fff;line-height:1.5;word-break:break-word;">' + escapeChatHtml(m.body) + '</div>' +
      '<div style="font-size:.7rem;color:var(--gray-400);margin-top:3px;text-align:right;display:flex;align-items:center;gap:3px;justify-content:flex-end">' + time + '</div></div>';
  } else {
    bubble.style.cssText = 'display:flex;gap:10px;align-items:flex-end;max-width:75%;align-self:flex-start;margin-bottom:14px;';
    bubble.innerHTML =
      '<div style="width:30px;height:30px;border-radius:50%;background:var(--green);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.7rem;color:var(--gold);flex-shrink:0">' + escapeChatHtml(initials) + '</div>' +
      '<div><div style="font-size:.72rem;color:var(--gray-400);margin-bottom:3px">' + escapeChatHtml(nameStr) + '</div>' +
      '<div style="background:var(--white);border:1px solid var(--gray-200);padding:10px 14px;border-radius:16px 16px 16px 4px;font-size:.87rem;color:var(--gray-900);line-height:1.5;word-break:break-word;">' + escapeChatHtml(m.body) + '</div>' +
      '<div style="font-size:.7rem;color:var(--gray-400);margin-top:3px">' + time + '</div></div>';
  }
  return bubble;
}

function renderMessages(messages, currentUserId, containerId, partnerId) {
  const container = document.getElementById(containerId);
  if (!container) return;
  const anchorId = containerId === 'chat-messages' ? 'chat-bottom' : 'c-chat-bottom';
  let anchor = document.getElementById(anchorId);
  if (!anchor) {
    anchor = document.createElement('div');
    anchor.id = anchorId;
    container.appendChild(anchor);
  }

  const isSwitchedPartner = container.dataset.partner !== String(partnerId);
  container.dataset.partner = String(partnerId);

  // If switched partner, clear previous messages
  if (isSwitchedPartner) {
    Array.from(container.children).forEach(child => {
      if (child.id !== anchorId) child.remove();
    });
  }

  // Remove placeholder notices when conversation exists
  container.querySelectorAll('span, p').forEach(p => {
    if (p.textContent.includes('coming soon') || p.textContent.includes('Select a student') || p.textContent.includes('Send a message to start')) {
      if (p.parentElement && p.parentElement !== container) p.parentElement.style.display = 'none';
      else p.style.display = 'none';
    }
  });

  // Remove optimistic temporary bubbles once confirmed server messages arrive
  const tempBubbles = container.querySelectorAll('[data-msg-id^="temp-"]');
  if (messages && messages.length > 0) {
    tempBubbles.forEach(b => b.remove());
  }

  // Find which message IDs are already in the DOM
  const existingIds = new Set();
  container.querySelectorAll('[data-msg-id]').forEach(el => {
    if (el.dataset.msgId) existingIds.add(el.dataset.msgId);
  });

  const newMsgs = (messages || []).filter(m => !existingIds.has(String(m.id)));
  if (newMsgs.length === 0 && !isSwitchedPartner) {
    return; // Already up to date!
  }

  const isNearBottom = (container.scrollHeight - container.scrollTop - container.clientHeight) < 140;
  let receivedFromOther = false;

  newMsgs.forEach(m => {
    const isMe = parseInt(m.sender_id) === currentUserId;
    if (!isMe) receivedFromOther = true;
    const nameStr = m.sender_counselor_name || m.sender_student_name || 'User';
    const initials = nameStr.trim().substring(0, 2).toUpperCase() || 'U';

    const bubble = createBubbleElement(m, isMe, initials, nameStr);
    container.insertBefore(bubble, anchor);
  });

  // Empty state handling
  if (container.querySelectorAll('[data-msg-id]').length === 0) {
    let emptyDiv = container.querySelector('.chat-empty-hint');
    if (!emptyDiv) {
      emptyDiv = document.createElement('div');
      emptyDiv.className = 'chat-empty-hint';
      emptyDiv.style.cssText = 'text-align:center;margin:auto;';
      emptyDiv.innerHTML = '<span style="font-size:.75rem;color:var(--gray-400);background:var(--gray-200);padding:4px 14px;border-radius:20px">Send a message to start conversing</span>';
      container.insertBefore(emptyDiv, anchor);
    }
  } else {
    const emptyDiv = container.querySelector('.chat-empty-hint');
    if (emptyDiv) emptyDiv.remove();
  }

  // Play subtle Messenger chime if a new message arrived from the partner
  if (!isSwitchedPartner && receivedFromOther) {
    playMessageChime();
  }

  // Auto-scroll to bottom
  if (isSwitchedPartner) {
    setTimeout(() => { anchor.scrollIntoView({ behavior: 'auto' }); }, 30);
  } else if (isNearBottom || receivedFromOther) {
    setTimeout(() => { anchor.scrollIntoView({ behavior: 'smooth' }); }, 30);
  }
}

/** Returns a human-friendly relative timestamp (JS-side mirror of PHP msgRelTime). */
function msgRelTimeJS(ts) {
  if (!ts || ts === '0000-00-00 00:00:00') return '';
  const dt   = new Date(ts.replace(' ', 'T'));
  const now  = new Date();
  const diff = Math.floor((now - dt) / 1000); // seconds
  if (diff < 60)    return 'Just now';
  if (diff < 3600)  return Math.floor(diff / 60) + 'm';
  if (diff < 86400) return Math.floor(diff / 3600) + 'h';
  if (diff < 604800) {
    const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    return days[dt.getDay()];
  }
  return (dt.getMonth()+1) + '/' + dt.getDate() + '/' + String(dt.getFullYear()).slice(-2);
}

function updateSidebarAndBadges(data, activePartnerId) {
  if (!data) return;

  // 1. Sidebar navigation unread badge for Messages
  const total = parseInt(data.unread_total) || 0;
  const navBadges = [
    document.getElementById('chat-badge'),
    document.getElementById('c-chat-badge')
  ];
  navBadges.forEach(b => {
    if (b) {
      if (total > 0) {
        b.textContent = total;
        b.style.display = 'inline-block';
      } else {
        b.style.display = 'none';
      }
    }
  });

  // 2. Per-conversation: update badge, preview text, timestamp, and re-sort sidebar
  if (!Array.isArray(data.conversations)) return;

  // Build a lookup: partner_id -> conversation data
  const convoMap = {};
  data.conversations.forEach(c => { convoMap[String(c.partner_id)] = c; });

  // Find sidebar containers (student portal has convo-*, counselor portal has c-convo-*)
  const studentList  = document.querySelector('#page-student [id^="convo-"]')?.parentElement;
  const counselorList= document.getElementById('c-student-list');

  [studentList, counselorList].forEach(container => {
    if (!container) return;

    // Collect all conversation items in this container
    const items = Array.from(container.querySelectorAll('[data-partner-id]'));
    if (!items.length) return;

    // For each item: update badge, preview text and timestamp
    items.forEach(item => {
      const pid    = String(item.dataset.partnerId);
      const conv   = convoMap[pid];
      const unread = conv ? (parseInt(conv.unread_count) || 0) : 0;
      const isActive = activePartnerId && String(activePartnerId) === pid;

      // --- Unread badge ---
      let badge = item.querySelector('.chat-unread-badge');
      if (unread > 0 && !isActive) {
        if (!badge) {
          badge = document.createElement('div');
          badge.className = 'chat-unread-badge';
          badge.style.cssText = 'position:absolute;right:0;top:50%;transform:translateY(-50%);background:var(--red);color:#fff;font-size:0.65rem;font-weight:700;padding:1px 6px;border-radius:10px;';
          const rightCol = item.querySelector('div[style*="position:relative"]') || item;
          rightCol.appendChild(badge);
        }
        badge.textContent = unread;
        badge.style.display = 'block';
      } else if (badge) {
        badge.style.display = 'none';
      }

      // --- Preview text ---
      if (conv && conv.last_body) {
        const preview = item.querySelector('.convo-preview');
        if (preview) {
          const trimmed = conv.last_body.length > 40
            ? conv.last_body.slice(0, 40) + '…'
            : conv.last_body;
          preview.textContent = trimmed;
        }
      }

      // --- Timestamp ---
      if (conv && conv.last_sent) {
        const tsEl = item.querySelector('.convo-ts');
        if (tsEl) {
          tsEl.dataset.ts = conv.last_sent;
          tsEl.textContent = msgRelTimeJS(conv.last_sent);
        }
        // Update data attr for sorting
        item.dataset.lastSent = conv.last_sent;
      }
    });

    // Re-sort items by data-last-sent descending (keep items that have no timestamp last)
    const sorted = items.slice().sort((a, b) => {
      const tsA = a.dataset.lastSent || '0000-00-00 00:00:00';
      const tsB = b.dataset.lastSent || '0000-00-00 00:00:00';
      return tsB.localeCompare(tsA);
    });

    // Only move items if the order actually changed (avoids unnecessary DOM mutations)
    let needsReorder = false;
    const current = Array.from(container.querySelectorAll('[data-partner-id]'));
    sorted.forEach((item, idx) => {
      if (current[idx] !== item) needsReorder = true;
    });

    if (needsReorder) {
      sorted.forEach(item => container.appendChild(item));
    }
  });
}


async function pollMessagesNow() {
  if (isPollingActive) return;
  isPollingActive = true;

  try {
    const ctx = getActiveChatContext();
    const partnerIdParam = ctx.partnerId ? '?partner_id=' + ctx.partnerId : '';
    const res = await fetch((window.BASE_URL || '') + '/message/updates' + partnerIdParam);
    if (!res.ok) {
      isPollingActive = false;
      return;
    }
    const data = await res.json();
    if (data.ok) {
      if (ctx.isViewOpen && ctx.partnerId && Array.isArray(data.messages)) {
        renderMessages(data.messages, data.current_user_id, ctx.containerId, ctx.partnerId);
      }
      updateSidebarAndBadges(data, ctx.partnerId);
    }
  } catch (e) {
    // Silently continue polling on connection drops
  } finally {
    isPollingActive = false;
  }
}

function initLiveMessaging() {
  // Pre-select first student conversation partner if available
  const firstStudentConvo = document.querySelector("#page-student [id^='convo-']");
  if (firstStudentConvo && !activeConvo) {
    const id = firstStudentConvo.id.replace('convo-', '');
    activeConvo = parseInt(id);
  }

  // Pre-select first counselor conversation partner if available
  const firstCounselorConvo = document.querySelector("#c-student-list .c-student-item");
  if (firstCounselorConvo && !activeCConvo) {
    const id = firstCounselorConvo.id.replace('c-convo-', '');
    activeCConvo = parseInt(id);
  }

  if (globalMessagePoller) clearInterval(globalMessagePoller);
  globalMessagePoller = setInterval(pollMessagesNow, 2000);

  // Immediate initial poll
  pollMessagesNow();

  // Instant poll when user returns to this tab
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) pollMessagesNow();
  });
  window.addEventListener('focus', () => {
    pollMessagesNow();
  });
}

function switchConvo(id, name, initials) {
  activeConvo = parseInt(id);
  if (name) {
    const el = document.getElementById('chat-counselor-name');
    if (el) el.textContent = name;
  }
  if (initials) {
    const el = document.getElementById('chat-counselor-avatar');
    if (el) el.textContent = initials;
  }

  document.querySelectorAll("[id^='convo-']").forEach(el => {
    if (el.id.startsWith('c-')) return;
    const isMatched = el.id === 'convo-' + id;
    el.style.background = isMatched ? 'var(--green-light)' : '';
    el.style.borderLeftColor = isMatched ? 'var(--green)' : 'transparent';
    const avatar = el.querySelector('div');
    if (avatar) {
      avatar.style.background = isMatched ? 'var(--green)' : 'var(--gray-200)';
      avatar.style.color = isMatched ? 'var(--gold)' : 'var(--gray-600)';
    }
    if (isMatched) {
      const badge = el.querySelector('.chat-unread-badge') || el.querySelector('div[style*="background:var(--red)"]');
      if (badge) badge.style.display = 'none';
    }
  });

  pollMessagesNow();
}

function sendChatMessage() {
  const input = document.getElementById('chat-input');
  if (!input) return;
  const text = input.value.trim();
  if (!text || !activeConvo) return;

  input.value = '';
  input.style.height = 'auto';

  // Optimistic UI update: instantly show message bubble
  const container = document.getElementById('chat-messages');
  const anchor = document.getElementById('chat-bottom');
  if (container && anchor) {
    const tempMsg = {
      id: 'temp-' + Date.now(),
      sender_id: 'me',
      body: text,
      sent_at: new Date().toISOString()
    };
    const bubble = createBubbleElement(tempMsg, true, 'ME', 'You');
    container.insertBefore(bubble, anchor);
    anchor.scrollIntoView({ behavior: 'smooth' });

    const emptyHint = container.querySelector('.chat-empty-hint');
    if (emptyHint) emptyHint.remove();
  }

  fetch((window.BASE_URL || '') + '/message/send', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ receiver_id: activeConvo, body: text })
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      pollMessagesNow();
    }
  })
  .catch(err => {
    console.error('Send error:', err);
  });
}

function scrollChatBottom() {
  setTimeout(() => {
    const el = document.getElementById('chat-bottom');
    if (el) el.scrollIntoView({ behavior: 'auto' });
  }, 40);
}

function autoResizeChat(el) {
  el.style.height = 'auto';
  el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

function chatEnterSend(e) {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    sendChatMessage();
  }
}

/* ── COUNSELOR CHAT ── */
function switchCConvo(id, name, initials) {
  activeCConvo = parseInt(id);
  if (name) {
    const el = document.getElementById('c-chat-student-name');
    if (el) el.textContent = name;
  }
  if (initials) {
    const el = document.getElementById('c-chat-avatar');
    if (el) el.textContent = initials;
  }

  document.querySelectorAll(".c-student-item").forEach(el => {
    const isMatched = el.id === 'c-convo-' + id;
    el.style.background = isMatched ? 'var(--green-light)' : '';
    el.style.borderLeftColor = isMatched ? 'var(--green)' : 'transparent';
    const avatar = el.querySelector('div');
    if (avatar) {
      avatar.style.background = isMatched ? 'var(--gold)' : 'var(--gray-200)';
      avatar.style.color = isMatched ? 'var(--green-dark)' : 'var(--gray-600)';
    }
    if (isMatched) {
      const badge = el.querySelector('.chat-unread-badge') || el.querySelector('div[style*="background:var(--red)"]');
      if (badge) badge.style.display = 'none';
    }
  });

  pollMessagesNow();
}

function cSendChatMessage() {
  const input = document.getElementById('c-chat-input');
  if (!input) return;
  const text = input.value.trim();
  if (!text || !activeCConvo) return;

  input.value = '';
  input.style.height = 'auto';

  // Optimistic UI update for counselor
  const container = document.getElementById('c-chat-messages');
  const anchor = document.getElementById('c-chat-bottom');
  if (container && anchor) {
    const tempMsg = {
      id: 'temp-' + Date.now(),
      sender_id: 'me',
      body: text,
      sent_at: new Date().toISOString()
    };
    const bubble = createBubbleElement(tempMsg, true, 'ME', 'You');
    container.insertBefore(bubble, anchor);
    anchor.scrollIntoView({ behavior: 'smooth' });

    const emptyHint = container.querySelector('.chat-empty-hint');
    if (emptyHint) emptyHint.remove();
  }

  fetch((window.BASE_URL || '') + '/message/send', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ receiver_id: activeCConvo, body: text })
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      pollMessagesNow();
    }
  })
  .catch(err => {
    console.error('Send error:', err);
  });
}

function cScrollBottom() {
  setTimeout(() => {
    const el = document.getElementById('c-chat-bottom');
    if (el) el.scrollIntoView({ behavior: 'auto' });
  }, 40);
}

function cAutoResizeChat(el) {
  el.style.height = 'auto';
  el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

function cChatEnterSend(e) {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    cSendChatMessage();
  }
}

function submitCounselingRequest(btn) {
  // Prevent duplicate submissions caused by repeated button clicks
  if (window._submittingCounselingRequest || (btn && btn.disabled)) {
    return;
  }

  const helperExpandDass = () => {
    if (typeof ensureDassSectionExpanded === 'function') {
      ensureDassSectionExpanded();
    } else {
      const body = document.getElementById('dass-section-body');
      const chevron = document.getElementById('dass-chevron');
      if (body && body.style.display === 'none') {
        body.style.display = 'block';
        if (chevron) chevron.style.transform = 'rotate(180deg)';
      }
    }
  };

  // 1. Validate DASS-21 Wellness Assessment completion
  const consentEl = document.getElementById('dass-consent');
  const consentBox = document.getElementById('dass-consent-box');
  const missingQuestions = [];
  const dassAnswers = {};

  for (let q = 1; q <= 21; q++) {
    const radio = document.querySelector('input[name="dass_q' + q + '"]:checked');
    const row = document.getElementById('dass-q-row-' + q);
    if (!radio) {
      missingQuestions.push(q);
      if (row) {
        row.classList.add('dass-unanswered');
        row.style.borderColor = '#ef4444';
        row.style.backgroundColor = '#fef2f2';
      }
    } else {
      dassAnswers['q' + q] = parseInt(radio.value, 10);
      if (row) {
        row.classList.remove('dass-unanswered');
        row.style.borderColor = '#e2e8f0';
        row.style.backgroundColor = (q % 2 === 0 ? '#f8fafc' : '#ffffff');
      }
    }
  }

  // Check consent first, then unanswered questions
  if (!consentEl || !consentEl.checked) {
    helperExpandDass();
    if (consentBox) {
      consentBox.style.border = '2px solid #ef4444';
      consentBox.style.outline = '2px solid #ef4444';
      consentBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else if (consentEl) {
      consentEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    stNotify('Please complete the Wellness Assessment before submitting your counseling request.', 'warn');
    return;
  }

  if (missingQuestions.length > 0) {
    helperExpandDass();
    const firstRow = document.getElementById('dass-q-row-' + missingQuestions[0]);
    if (firstRow) {
      firstRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    stNotify('Please complete the Wellness Assessment before submitting your counseling request.', 'warn');
    return;
  }

  // 2. Validate standard request form fields
  const categoryEl = document.getElementById('req-category');
  const descEl = document.getElementById('req-description');
  const actionEl = document.getElementById('req-action');
  const visitNature = document.querySelector('input[name="visit-nature"]:checked');
  const sessionType = document.querySelector('input[name="session-type"]:checked');

  const category = categoryEl ? categoryEl.value : '';
  let description = descEl ? descEl.value.trim() : '';
  const actionTaken = actionEl ? actionEl.value.trim() : '';

  const selectedOpt = categoryEl && categoryEl.selectedIndex >= 0 ? categoryEl.options[categoryEl.selectedIndex] : null;
  const categoryId = selectedOpt && selectedOpt.dataset.catId ? parseInt(selectedOpt.dataset.catId) : null;
  const concernId = selectedOpt && (selectedOpt.dataset.concernId || selectedOpt.dataset.subId) ? parseInt(selectedOpt.dataset.concernId || selectedOpt.dataset.subId) : null;
  const subcategoryId = concernId;

  if (!category) {
    if (categoryEl) categoryEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    stNotify('Please select a Primary Concern Category.', 'warn');
    return;
  }

  // Requirement: If "Others" is selected, require the student to describe their concern in the existing Brief Description field
  if (category.toLowerCase().includes('other') && !description) {
    if (descEl) descEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    stNotify('Please describe your concern in the Brief Description field when selecting Others.', 'warn');
    return;
  }

  if (!description) {
    if (descEl) descEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    stNotify('Please provide a Brief Description of your concern.', 'warn');
    return;
  }

  // Combine action taken into description if provided
  if (actionTaken) {
    description += "\n\nAction Taken:\n" + actionTaken;
  }

  let urgency = 'Normal';
  if (visitNature && visitNature.value === 'referral') {
    urgency = 'Urgent';
  }

  let mode_of_session = 'Face-to-Face';
  if (sessionType && sessionType.value !== 'face-to-face') {
    mode_of_session = 'Online';
  }

  // Build unified payload including all 21 assessment answers + consent
  const payload = Object.assign({}, dassAnswers, {
    concern_category: category,
    category_id: categoryId,
    concern_id: concernId,
    subcategory_id: subcategoryId,
    concern_detail: description,
    urgency: urgency,
    mode_of_session: mode_of_session,
    consent: true,
    dass_consent: true
  });

  const doSubmit = () => {
    window._submittingCounselingRequest = true;
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Submitting...';
    }

    fetch((window.BASE_URL || '') + '/student/submitrequest', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(r => r.json())
      .then(data => {
        if (data.ok) {
          // Reset form fields
          if (categoryEl) categoryEl.value = '';
          if (descEl) descEl.value = '';
          if (actionEl) actionEl.value = '';
          if (typeof resetDassForm === 'function') resetDassForm();

          window._submittingCounselingRequest = false;
          if (btn) {
            btn.disabled = false;
            btn.textContent = 'Submit Request';
          }

          if (typeof showReqSubmittedModal === 'function') {
            showReqSubmittedModal();
          } else {
            if (typeof sessionStorage !== 'undefined') {
              sessionStorage.setItem('activeStudentTab', 'appointments');
              sessionStorage.setItem('showRequestSuccessReminder', '1');
            }
            window.location.reload();
          }
        } else {
          window._submittingCounselingRequest = false;
          if (btn) {
            btn.disabled = false;
            btn.textContent = 'Submit Request';
          }

          stNotify(data.error || 'Submission failed.', 'error');

          // If backend validation failed due to wellness assessment
          if (data.error && data.error.toLowerCase().includes('wellness assessment')) {
            helperExpandDass();
            if (data.missing_questions && data.missing_questions.length > 0) {
              data.missing_questions.forEach(q => {
                const row = document.getElementById('dass-q-row-' + q);
                if (row) {
                  row.classList.add('dass-unanswered');
                  row.style.borderColor = '#ef4444';
                  row.style.backgroundColor = '#fef2f2';
                }
              });
              const first = document.getElementById('dass-q-row-' + data.missing_questions[0]);
              if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
          }
        }
      })
      .catch(err => {
        console.error('Request error:', err);
        window._submittingCounselingRequest = false;
        if (btn) {
          btn.disabled = false;
          btn.textContent = 'Submit Request';
        }
        stNotify('Network error. Check connection.', 'error');
      });
  };

  // Show confirmation modal
  if (typeof stConfirm === 'function') {
    stConfirm('Are you sure you want to submit this counseling request? A counselor will review your concern and schedule an appointment.', doSubmit);
  } else {
    const modal = document.getElementById('st-notify-modal');
    const icon = document.getElementById('st-notify-icon');
    const title = document.getElementById('st-notify-title');
    const msg = document.getElementById('st-notify-msg');

    if (!modal) {
      doSubmit();
      return;
    }

    icon.innerHTML = '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
    title.textContent = 'Submit Request?';
    title.style.color = '#e67e22';
    msg.textContent = 'Are you sure you want to submit this counseling request? A counselor will review your concern and schedule an appointment.';

    const btnArea = modal.querySelector('div > div');
    const existingBtn = btnArea ? btnArea.querySelector('button') : null;
    if (!btnArea || !existingBtn) {
      doSubmit();
      return;
    }
    const origHTML = existingBtn.outerHTML;
    existingBtn.outerHTML = `
      <div style="display:flex;gap:10px;justify-content:center">
        <button onclick="document.getElementById('st-notify-modal').style.display='none';"
          style="padding:10px 28px;background:var(--gray-200);border:none;border-radius:8px;cursor:pointer;font-weight:600;color:var(--gray-700);font-size:.9rem">Cancel</button>
        <button id="st-confirm-yes-btn" onclick="document.getElementById('st-notify-modal').style.display='none'; window._stConfirmAction && window._stConfirmAction();"
          style="padding:10px 28px;background:var(--green);border:none;border-radius:8px;cursor:pointer;font-weight:600;color:#fff;font-size:.9rem">Yes, Submit</button>
      </div>`;
    window._stConfirmAction = () => {
      const confirmDiv = btnArea.querySelector('div:last-child');
      if (confirmDiv) confirmDiv.outerHTML = origHTML;
      window._stConfirmAction = null;
      doSubmit();
    };
    modal.style.display = 'flex';

    const observer = new MutationObserver(() => {
      if (modal.style.display === 'none') {
        const confirmDiv = btnArea.querySelector('div:last-child');
        if (confirmDiv && confirmDiv.querySelector('#st-confirm-yes-btn')) {
          confirmDiv.outerHTML = origHTML;
        }
        window._stConfirmAction = null;
        observer.disconnect();
      }
    });
    observer.observe(modal, { attributes: true, attributeFilter: ['style'] });
  }
}