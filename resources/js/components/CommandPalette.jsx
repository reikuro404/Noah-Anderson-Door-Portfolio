import React, { useState, useEffect, useMemo } from 'react';

const ITEMS = [
  { group: 'Pages', label: 'Home', meta: '/', href: '/' },
  { group: 'Pages', label: 'Selected Results', meta: '/results', href: '/results' },
  { group: 'Pages', label: 'Pricing & Plans', meta: '/pricing', href: '/pricing' },
  { group: 'Pages', label: '90-Day Process', meta: '/process', href: '/process' },
  { group: 'Pages', label: 'Growth Playbooks', meta: '/playbooks', href: '/playbooks' },
  { group: 'Pages', label: 'About', meta: '/about', href: '/about' },
  { group: 'Pages', label: 'Request Free Audit', meta: '/audit', href: '/audit' },
  { group: 'Pages', label: 'Contact', meta: '/contact', href: '/contact' },
  { group: 'Services', label: 'SEO Expert', meta: '/seo-expert', href: '/seo-expert' },
  { group: 'Services', label: 'Meta Ads', meta: '/meta-ads', href: '/meta-ads' },
  { group: 'Services', label: 'Google Ads', meta: '/google-ads', href: '/google-ads' },
  { group: 'Services', label: 'Shopify Store Management', meta: '/shopify-store-management', href: '/shopify-store-management' },
  { group: 'Actions', label: 'Toggle Light / Dark Mode', meta: 'theme', action: 'theme' },
  { group: 'Actions', label: 'Copy contact@abdulmanan.com', meta: 'clipboard', action: 'copy' },
];

export default function CommandPalette() {
  const [open, setOpen] = useState(false);
  const [q, setQ] = useState('');
  const [toast, setToast] = useState('');

  const showToast = (msg) => {
    setToast(msg);
    setTimeout(() => setToast(''), 2200);
  };

  useEffect(() => {
    window.__amToast = showToast;
    const onKey = (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        setOpen((v) => !v);
      } else if (e.key === 'Escape') {
        setOpen(false);
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  const filtered = useMemo(() => {
    const s = q.trim().toLowerCase();
    return s ? ITEMS.filter((i) => i.label.toLowerCase().includes(s) || i.meta.toLowerCase().includes(s)) : ITEMS;
  }, [q]);

  const run = (item) => {
    setOpen(false);
    setQ('');
    if (item.href) {
      window.location.href = item.href;
    } else if (item.action === 'theme') {
      const next = document.documentElement.getAttribute('data-mode') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-mode', next);
      try { localStorage.setItem('abdul-mode', next); } catch {}
      showToast(`Switched to ${next} mode`);
    } else if (item.action === 'copy') {
      navigator.clipboard?.writeText('contact@abdulmanan.com').then(() => showToast('Copied contact@abdulmanan.com'));
    }
  };

  return (
    <>
      <button
        type="button"
        onClick={() => setOpen(true)}
        className="hidden md:inline-flex fixed left-5 bottom-5 z-50 items-center gap-2 h-9 px-3.5 rounded-full border border-[var(--line)] bg-[var(--panel)] text-xs font-medium cursor-pointer hover:border-[var(--fg)] transition-colors"
        aria-label="Open command menu"
      >
        <span>Search &amp; jump</span>
        <kbd className="font-mono-meta text-[0.66rem] px-1.5 py-0.5 rounded border border-[var(--line)] text-[var(--muted)]">Ctrl K</kbd>
      </button>

      {open && (
        <div className="cmdk-scrim" role="dialog" aria-modal="true" onClick={(e) => { if (e.target === e.currentTarget) setOpen(false); }}>
          <div className="cmdk-box">
            <div className="flex items-center gap-2.5 px-4 py-3 border-b border-[var(--line)]">
              <input
                autoFocus
                value={q}
                onChange={(e) => setQ(e.target.value)}
                placeholder="Jump to a page, service, or action..."
                className="flex-1 bg-transparent outline-none text-sm"
              />
              <kbd className="font-mono-meta text-[0.66rem] px-1.5 py-0.5 rounded border border-[var(--line)] text-[var(--muted)]">Esc</kbd>
            </div>
            <div className="max-h-[55vh] overflow-y-auto p-2 grid gap-0.5">
              {filtered.map((item) => (
                <button
                  key={item.label}
                  type="button"
                  onClick={() => run(item)}
                  className="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium text-left hover:bg-[rgba(var(--fg-rgb),0.06)] cursor-pointer transition-colors"
                >
                  <span>{item.label}</span>
                  <small className="font-mono-meta text-[0.7rem] text-[var(--muted)]">{item.meta}</small>
                </button>
              ))}
              {filtered.length === 0 && (
                <p className="px-3 py-4 text-sm text-[var(--muted)]">No matching pages.</p>
              )}
            </div>
          </div>
        </div>
      )}

      {toast && <div className="sonner" role="status">{toast}</div>}
    </>
  );
}
