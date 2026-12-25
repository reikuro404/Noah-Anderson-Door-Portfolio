import React from 'react';
import { createRoot } from 'react-dom/client';
import InteractiveDoors from './components/InteractiveDoors';
import ResultsLedger from './components/ResultsLedger';
import PricingToggle from './components/PricingToggle';
import PlaybookChecklists from './components/PlaybookChecklists';
import CommandPalette from './components/CommandPalette';

const mount = (id, Component, propName) => {
  const el = document.getElementById(id);
  if (!el) return;
  const raw = el.getAttribute('data-props');
  const props = raw ? JSON.parse(raw) : {};
  createRoot(el).render(<Component {...(propName ? { [propName]: props } : props)} />);
};

mount('doors-root', InteractiveDoors, 'services');
mount('results-root', ResultsLedger, 'studies');
mount('pricing-root', PricingToggle, 'plans');
mount('playbooks-root', PlaybookChecklists, 'playbooks');

const cmdkEl = document.getElementById('cmdk-root');
if (cmdkEl) {
  createRoot(cmdkEl).render(<CommandPalette />);
}

// Theme toggle button in header
document.getElementById('modeBtn')?.addEventListener('click', () => {
  const next = document.documentElement.getAttribute('data-mode') === 'dark' ? 'light' : 'dark';
  document.documentElement.setAttribute('data-mode', next);
  try { localStorage.setItem('abdul-mode', next); } catch {}
  window.__amToast?.(`Switched to ${next} mode`);
});

// Scroll-stop discipline counter (IntersectionObserver — zero scroll layout thrash)
const panels = [...document.querySelectorAll('.stop-panel')];
const bigNum = document.getElementById('stopNum');
const stopCap = document.getElementById('stopCap');
const stopBar = document.getElementById('stopBar');
if (panels.length && bigNum && 'IntersectionObserver' in window) {
  const activate = (el) => {
    panels.forEach((p) => p.classList.toggle('opacity-100', p === el));
    panels.forEach((p) => p.classList.toggle('opacity-40', p !== el));
    const idx = Number(el.dataset.idx || 1);
    bigNum.textContent = String(idx).padStart(2, '0');
    if (stopCap) stopCap.textContent = el.dataset.cap || '';
    if (stopBar) stopBar.style.transform = `scaleX(${idx / panels.length})`;
  };
  const io = new IntersectionObserver(
    (entries) => {
      for (const e of entries) {
        if (e.isIntersecting) activate(e.target);
      }
    },
    { rootMargin: '-40% 0px -45% 0px', threshold: 0 }
  );
  panels.forEach((p) => io.observe(p));
  activate(panels[0]);
}
