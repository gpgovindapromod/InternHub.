// InternHub – Compiled App JS
// Source: src/js/app.js (compiled for production without bundler)

document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initModals();
  initAlerts();
  initDropdowns();
  initAnimations();
});

// ─── Sidebar ───────────────────────────────────────────────────────────────
function initSidebar() {
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebar-overlay');
  const closeBtn = document.getElementById('sidebar-close');

  document.querySelectorAll('[data-sidebar-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      sidebar?.classList.toggle('open');
      overlay?.classList.toggle('active');
    });
  });

  function closeSidebar() {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('active');
  }

  closeBtn?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);

  // Active link highlighting
  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && currentPath.endsWith(href.split('/').pop())) {
      link.classList.add('active');
    }
  });
}

// ─── Modals ────────────────────────────────────────────────────────────────
function initModals() {
  document.querySelectorAll('[data-modal-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-modal-open');
      document.getElementById(id)?.classList.remove('hidden');
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.modal-wrapper')?.classList.add('hidden');
    });
  });

  document.querySelectorAll('.modal-wrapper').forEach(modal => {
    modal.addEventListener('click', e => {
      if (e.target === modal) modal.classList.add('hidden');
    });
  });
}

// ─── Alerts ────────────────────────────────────────────────────────────────
function initAlerts() {
  document.querySelectorAll('[data-alert-close]').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.alert')?.remove());
  });

  document.querySelectorAll('[data-auto-dismiss]').forEach(alert => {
    const delay = parseInt(alert.getAttribute('data-auto-dismiss')) || 4000;
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 400);
    }, delay);
  });
}

// ─── Dropdowns ─────────────────────────────────────────────────────────────
function initDropdowns() {
  document.querySelectorAll('[data-dropdown-toggle]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const target = document.getElementById(btn.getAttribute('data-dropdown-toggle'));
      document.querySelectorAll('[data-dropdown]').forEach(d => {
        if (d !== target) d.classList.add('hidden');
      });
      target?.classList.toggle('hidden');
    });
  });

  document.addEventListener('click', () => {
    document.querySelectorAll('[data-dropdown]').forEach(d => d.classList.add('hidden'));
  });
}

// ─── Animations ────────────────────────────────────────────────────────────
function initAnimations() {
  // Animate count-up numbers
  document.querySelectorAll('[data-count]').forEach(el => {
    const target   = parseInt(el.getAttribute('data-count').replace(/\D/g, ''));
    const duration = 1400;
    const start    = performance.now();

    function update(now) {
      const elapsed  = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const eased    = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target).toLocaleString();
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  });

  // Intersection observer fade-in
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('opacity-100', 'translate-y-0');
          entry.target.classList.remove('opacity-0', 'translate-y-4');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => {
      el.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-500');
      observer.observe(el);
    });
  }
}

// ─── Table Filter ──────────────────────────────────────────────────────────
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;

  const query = input.value.toLowerCase();
  table.querySelectorAll('tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
  });
}

// ─── Confirm dialog ────────────────────────────────────────────────────────
function confirmAction(message, callback) {
  if (confirm(message || 'Are you sure?')) callback();
}

// ─── Toast notifications ───────────────────────────────────────────────────
function showToast(message, type = 'success') {
  const colors = {
    success: 'bg-green-500',
    error:   'bg-red-500',
    warning: 'bg-amber-500',
    info:    'bg-primary',
  };

  // Remove existing toasts
  document.querySelectorAll('.internhub-toast').forEach(t => t.remove());

  const toast = document.createElement('div');
  toast.className = `internhub-toast fixed bottom-6 right-6 z-[9999] px-5 py-3 rounded-xl text-white text-sm font-medium shadow-xl ${colors[type] || colors.info} transition-all duration-300 translate-y-2 opacity-0 flex items-center gap-2`;

  const icons = {
    success: '✓',
    error:   '✕',
    warning: '⚠',
    info:    'ℹ',
  };

  toast.innerHTML = `<span class="text-base">${icons[type] || ''}</span><span>${message}</span>`;
  document.body.appendChild(toast);

  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      toast.classList.remove('translate-y-2', 'opacity-0');
    });
  });

  setTimeout(() => {
    toast.classList.add('translate-y-2', 'opacity-0');
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

// Expose to global scope
window.filterTable  = filterTable;
window.confirmAction = confirmAction;
window.showToast    = showToast;
