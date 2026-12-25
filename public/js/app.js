document.addEventListener('DOMContentLoaded', function () {
  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Off-canvas sidebar drawer (< 992px)
  var toggle = document.getElementById('menuToggle');
  var sidebar = document.getElementById('sidebar');
  var overlay = document.getElementById('sidebarOverlay');
  if (toggle && sidebar) {
    var closeDrawer = function () {
      sidebar.classList.remove('open');
      if (overlay) overlay.classList.remove('show');
    };
    toggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
      if (overlay) overlay.classList.toggle('show');
    });
    if (overlay) {
      overlay.addEventListener('click', closeDrawer);
    }
  }

  // Toast notifications (auto-dismiss 4s + close button)
  document.querySelectorAll('.toast').forEach(function (toast) {
    var btn = toast.querySelector('.toast-close');
    var dismiss = function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(20px)';
      setTimeout(function () { toast.remove(); }, 200);
    };
    if (btn) btn.addEventListener('click', dismiss);
    setTimeout(dismiss, 4000);
  });

  // Custom Confirm Modal for .js-confirm-delete and form[data-confirm]
  var modal = document.getElementById('confirmDeleteModal');
  var modalMsg = document.getElementById('confirmModalMessage');
  var modalConfirm = document.getElementById('confirmModalSubmit');
  var modalCancel = document.getElementById('confirmModalCancel');
  var pendingForm = null;

  var closeModal = function () {
    if (modal) modal.classList.remove('open');
    pendingForm = null;
  };
  if (modalCancel) modalCancel.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });
  }
  if (modalConfirm) {
    modalConfirm.addEventListener('click', function () {
      if (pendingForm) {
        modalConfirm.disabled = true;
        modalConfirm.innerHTML = '<span class="btn-spinner"></span> Deleting...';
        pendingForm.dataset.confirmed = '1';
        pendingForm.submit();
      }
    });
  }

  document.querySelectorAll('form.js-confirm-delete, form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (form.dataset.confirmed === '1') return;
      e.preventDefault();
      var msg = form.getAttribute('data-message') || form.getAttribute('data-confirm') || 'Are you sure? This cannot be undone.';
      if (modal && modalMsg) {
        pendingForm = form;
        modalMsg.textContent = msg;
        if (modalConfirm) {
          modalConfirm.disabled = false;
          modalConfirm.textContent = form.classList.contains('js-confirm-delete') ? 'Delete' : 'Confirm';
        }
        modal.classList.add('open');
      }
    });
  });

  // Client-side required feedback & double-submit spinner
  document.querySelectorAll('form').forEach(function (form) {
    if (form.classList.contains('js-confirm-delete') || form.hasAttribute('data-confirm')) return;
    form.addEventListener('submit', function (e) {
      if (form.hasAttribute('data-validate')) {
        var valid = true;
        form.querySelectorAll('[required]').forEach(function (el) {
          if (!el.value || !el.value.trim()) {
            valid = false;
            el.style.borderColor = '#dc2626';
          } else {
            el.style.borderColor = '#cbd5e1';
          }
        });
        if (!valid) {
          e.preventDefault();
          return;
        }
      }
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled && !form.hasAttribute('data-no-spinner')) {
        btn.disabled = true;
        var label = btn.textContent.trim();
        btn.innerHTML = '<span class="btn-spinner"></span> ' + (label ? label : 'Processing...');
      }
    });
  });

  // Password show/hide toggle
  var pwToggle = document.getElementById('togglePassword');
  var pwInput = document.getElementById('password');
  if (pwToggle && pwInput) {
    pwToggle.addEventListener('click', function () {
      var isHidden = pwInput.type === 'password';
      pwInput.type = isHidden ? 'text' : 'password';
      pwToggle.textContent = isHidden ? 'Hide' : 'Show';
    });
  }

  // Stat card count-up animation
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var target = parseFloat(el.getAttribute('data-count'));
    if (isNaN(target) || prefersReduced) return;
    var prefix = el.getAttribute('data-prefix') || '';
    var suffix = el.getAttribute('data-suffix') || '';
    var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    var start = 0;
    var duration = 450;
    var startTime = performance.now();
    var step = function (now) {
      var p = Math.min(1, (now - startTime) / duration);
      var val = start + (target - start) * p;
      el.textContent = prefix + val.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

  // Generic live search box for .data-table
  document.querySelectorAll('.js-table-search').forEach(function (input) {
    input.addEventListener('input', function () {
      var q = input.value.toLowerCase().trim();
      var card = input.closest('.card') || document;
      var table = card.querySelector('table.data-table');
      if (!table || !table.tBodies[0]) return;
      Array.from(table.tBodies[0].rows).forEach(function (row) {
        if (row.querySelector('.empty-state')) return;
        row.style.display = row.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
      });
    });
  });

  // Student login account toggle
  var createLoginCb = document.getElementById('createLoginCb');
  var loginFields = document.getElementById('studentLoginFields');
  if (createLoginCb && loginFields) {
    var syncLoginFields = function () {
      loginFields.style.display = createLoginCb.checked ? 'grid' : 'none';
    };
    createLoginCb.addEventListener('change', syncLoginFields);
    syncLoginFields();
  }

  // Fee amount auto-suggestion by student room capacity
  var feeStudentSelect = document.getElementById('feeStudentSelect');
  var feeAmountInput = document.getElementById('feeAmountInput');
  if (feeStudentSelect && feeAmountInput) {
    feeStudentSelect.addEventListener('change', function () {
      var opt = feeStudentSelect.options[feeStudentSelect.selectedIndex];
      var suggested = opt ? opt.getAttribute('data-suggested') : '';
      if (suggested) feeAmountInput.value = suggested;
    });
  }

  // User create role toggle
  var userRoleSelect = document.getElementById('userRoleSelect');
  var rollWrap = document.getElementById('userRollWrap');
  var desigWrap = document.getElementById('userDesigWrap');
  if (userRoleSelect && rollWrap && desigWrap) {
    var syncUserRole = function () {
      var isStudent = userRoleSelect.value === 'student';
      rollWrap.style.display = isStudent ? 'block' : 'none';
      desigWrap.style.display = isStudent ? 'none' : 'block';
    };
    userRoleSelect.addEventListener('change', syncUserRole);
    syncUserRole();
  }
});
