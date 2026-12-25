import React, { useState } from 'react';

export default function PricingToggle({ plans = [] }) {
  const [cycle, setCycle] = useState('monthly');

  return (
    <div>
      <div className="inline-flex items-center gap-1 p-1 rounded-full border border-[var(--line)] bg-[var(--panel)] mb-10" role="group" aria-label="Billing cycle">
        <button
          type="button"
          onClick={() => setCycle('monthly')}
          className="h-9 px-4 rounded-full text-sm font-medium cursor-pointer transition-colors"
          style={cycle === 'monthly' ? { background: 'var(--btn-bg)', color: 'var(--btn-fg)' } : { color: 'var(--muted)' }}
        >
          Monthly
        </button>
        <button
          type="button"
          onClick={() => setCycle('quarterly')}
          className="h-9 px-4 rounded-full text-sm font-medium cursor-pointer transition-colors"
          style={cycle === 'quarterly' ? { background: 'var(--btn-bg)', color: 'var(--btn-fg)' } : { color: 'var(--muted)' }}
        >
          Quarterly <span className="font-mono-meta text-[0.68rem] ml-1" style={{ color: cycle === 'quarterly' ? 'inherit' : 'var(--accent)' }}>−15%</span>
        </button>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {plans.map((p) => (
          <article
            key={p.name}
            className="flex flex-col gap-5 p-7 rounded-2xl border bg-[var(--panel)]"
            style={{ borderColor: p.featured ? 'var(--fg)' : 'var(--line)' }}
          >
            <span className="font-mono-meta text-[0.68rem] uppercase tracking-wider px-2.5 py-1 rounded-full w-fit border border-[var(--line)] text-[var(--muted)]">
              {p.tier}
            </span>
            <div>
              <h2 className="font-display text-2xl font-medium tracking-tight">{p.name}</h2>
              <p className="text-sm text-[var(--muted)] mt-1.5 leading-relaxed">{p.desc}</p>
            </div>
            <div className="flex items-baseline gap-1.5">
              <b className="font-display text-4xl font-medium tracking-tight tnum">
                ${(cycle === 'monthly' ? p.monthly : p.quarterly).toLocaleString()}
              </b>
              <span className="text-sm text-[var(--muted)]">/ month</span>
            </div>
            <ul className="grid gap-2.5 pt-4 border-t border-[var(--line)] text-sm text-[var(--muted)] flex-1">
              {p.features.map((f) => (
                <li key={f} className="flex gap-2.5">
                  <span style={{ color: 'var(--accent)' }}>✓</span>
                  <span>{f}</span>
                </li>
              ))}
            </ul>
            <a href={p.href} className={p.featured ? 'uv-btn w-full' : 'btn-outline w-full'}>
              {p.cta}
            </a>
          </article>
        ))}
      </div>
    </div>
  );
}
