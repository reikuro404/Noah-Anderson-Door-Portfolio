import React, { useState, useEffect } from 'react';

const FILTERS = ['all', 'seo', 'meta', 'google', 'shopify'];
const LABELS = { all: 'All', seo: 'SEO', meta: 'Meta Ads', google: 'Google Ads', shopify: 'Shopify' };

export default function PlaybookChecklists({ playbooks = [] }) {
  const [filter, setFilter] = useState('all');
  const [checked, setChecked] = useState(() => {
    try {
      return JSON.parse(localStorage.getItem('am-laravel-pb') || '{}');
    } catch {
      return {};
    }
  });

  useEffect(() => {
    try {
      localStorage.setItem('am-laravel-pb', JSON.stringify(checked));
    } catch {}
  }, [checked]);

  const toggle = (key) => setChecked((prev) => ({ ...prev, [key]: !prev[key] }));
  const visible = filter === 'all' ? playbooks : playbooks.filter((p) => p.cat === filter);

  return (
    <div>
      <div className="flex flex-wrap gap-2 mb-8" role="tablist" aria-label="Filter playbooks">
        {FILTERS.map((f) => (
          <button
            key={f}
            type="button"
            onClick={() => setFilter(f)}
            className="h-9 px-4 rounded-full border text-sm font-medium cursor-pointer transition-colors"
            style={
              filter === f
                ? { background: 'var(--btn-bg)', color: 'var(--btn-fg)', borderColor: 'transparent' }
                : { borderColor: 'var(--line)', color: 'var(--muted)' }
            }
          >
            {LABELS[f]}
          </button>
        ))}
      </div>

      <div className="grid gap-6">
        {visible.map((pb) => {
          const done = pb.items.filter((_, idx) => checked[`${pb.id}-${idx}`]).length;
          return (
            <article key={pb.id} id={pb.id} className="p-6 sm:p-8 rounded-2xl border border-[var(--line)] bg-[var(--panel)]">
              <div className="flex flex-wrap justify-between items-baseline gap-2 pb-4 mb-5 border-b border-[var(--line)]">
                <div>
                  <span className="font-mono-meta text-[0.7rem] uppercase tracking-wider text-[var(--muted)]">{pb.label}</span>
                  <h2 className="font-display text-2xl font-medium tracking-tight mt-1">{pb.title}</h2>
                </div>
                <span className="font-mono-meta text-xs font-medium" style={{ color: 'var(--accent)' }}>
                  {done} / {pb.items.length} done
                </span>
              </div>
              <div className="grid gap-2.5">
                {pb.items.map((item, idx) => {
                  const key = `${pb.id}-${idx}`;
                  const isDone = !!checked[key];
                  return (
                    <label
                      key={key}
                      className="flex items-start gap-3 p-2 rounded-lg cursor-pointer hover:bg-[rgba(var(--fg-rgb),0.03)] transition-colors"
                    >
                      <input
                        type="checkbox"
                        checked={isDone}
                        onChange={() => toggle(key)}
                        className="mt-1 w-4 h-4 accent-[#166534] shrink-0"
                      />
                      <span className={`text-sm leading-relaxed ${isDone ? 'line-through text-[var(--subtle)]' : ''}`}>
                        {item}
                      </span>
                    </label>
                  );
                })}
              </div>
            </article>
          );
        })}
      </div>
    </div>
  );
}
