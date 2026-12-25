import React, { useState, useEffect } from 'react';

const FILTERS = [
  { key: 'all', label: 'All' },
  { key: 'seo', label: 'SEO' },
  { key: 'meta', label: 'Meta Ads' },
  { key: 'google', label: 'Google Ads' },
  { key: 'shopify', label: 'Shopify' },
];

export default function ResultsLedger({ studies = [] }) {
  const [filter, setFilter] = useState('all');
  const [active, setActive] = useState(null);

  useEffect(() => {
    const onKey = (e) => { if (e.key === 'Escape') setActive(null); };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  const visible = filter === 'all' ? studies : studies.filter((s) => s.cat === filter);

  return (
    <div>
      <div className="flex flex-wrap gap-6 border-b border-[var(--line)] pb-3.5" role="tablist" aria-label="Filter case studies">
        {FILTERS.map((f) => {
          const on = filter === f.key;
          return (
            <button
              key={f.key}
              type="button"
              role="tab"
              aria-selected={on}
              onClick={() => setFilter(f.key)}
              className="relative text-sm font-medium cursor-pointer transition-colors"
              style={{ color: on ? 'var(--fg)' : 'var(--muted)' }}
            >
              {f.label}
              {on && (
                <span
                  aria-hidden="true"
                  className="absolute left-0 right-0 -bottom-[15px] h-[1.5px]"
                  style={{ background: 'var(--fg)' }}
                />
              )}
            </button>
          );
        })}
      </div>

      <div className="flex flex-col">
        {visible.map((s) => (
          <button
            key={s.num}
            type="button"
            onClick={() => setActive(s)}
            className="ed-row"
          >
            <span className="font-mono-meta text-xs text-[var(--muted)]">{s.num}</span>
            <span>
              <span className="block font-display text-xl font-medium tracking-tight">{s.title}</span>
              <span className="block text-sm text-[var(--muted)] mt-1">{s.sub}</span>
            </span>
            <span className="ed-meta font-mono-meta text-xs text-[var(--muted)] leading-relaxed">
              {s.badge}<br />{s.source}
            </span>
            <span className="ed-stat font-display text-2xl font-medium tracking-tight tnum">{s.metric}</span>
            <span className="ed-arrow text-[var(--muted)]" aria-hidden="true">→</span>
          </button>
        ))}
      </div>

      {active && (
        <div
          className="cmdk-scrim"
          role="dialog"
          aria-modal="true"
          onClick={(e) => { if (e.target === e.currentTarget) setActive(null); }}
        >
          <div className="cmdk-box p-6 sm:p-8 relative">
            <button
              type="button"
              onClick={() => setActive(null)}
              aria-label="Close"
              className="absolute right-4 top-4 w-8 h-8 rounded-full border border-[var(--line)] grid place-items-center text-sm cursor-pointer"
            >
              ✕
            </button>
            <div className="inline-flex items-center gap-2 font-mono-meta text-[0.7rem] uppercase tracking-wider text-[var(--muted)]">
              <i className="w-2 h-2 rounded-full" style={{ background: active.color }} />
              {active.badge}
            </div>
            <h3 className="font-display text-2xl sm:text-3xl font-medium tracking-tight mt-2">{active.title}</h3>
            <p className="font-display text-xl font-medium mt-1" style={{ color: 'var(--accent)' }}>{active.metric}</p>
            <div className="grid gap-3 mt-5 pt-5 border-t border-[var(--line)] text-sm text-[var(--muted)] leading-relaxed">
              <p><strong className="text-[var(--fg)] font-medium">Problem:</strong> {active.problem}</p>
              <p><strong className="text-[var(--fg)] font-medium">Execution:</strong> {active.work}</p>
              <p><strong className="text-[var(--fg)] font-medium">Outcome:</strong> {active.outcome}</p>
            </div>
            <div className="mt-6 flex flex-wrap gap-3">
              <a href="/audit" className="uv-btn">Request free 5-min audit →</a>
              <button type="button" onClick={() => setActive(null)} className="btn-outline">Close</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
