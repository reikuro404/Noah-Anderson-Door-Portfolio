import React from 'react';

export default function InteractiveDoors({ services = [] }) {
  return (
    <div className="doors-grid">
      {services.map((s) => (
        <a key={s.slug} href={`/${s.slug}`} className="door-frame group">
          <div className="door-arch">
            <div className="door-room">
              <span className="font-mono-meta text-[0.7rem] uppercase tracking-wider opacity-70">{s.duration}</span>
              <span className="font-display text-xl font-medium mt-1">{s.metric}</span>
              <span className="text-xs opacity-75 mt-2">Enter room →</span>
            </div>
            <div className="door-slab" style={{ '--dc': s.color }}>
              <span className="font-mono-meta text-[0.72rem] tracking-widest opacity-80">{s.num}</span>
              <div className="door-flutes" aria-hidden="true">
                <i /><i /><i /><i />
              </div>
              <div className="door-knob" aria-hidden="true" />
              <div className="text-center relative z-10 mt-auto">
                <div className="font-display text-lg font-medium tracking-tight">{s.name}</div>
                <div className="text-[0.76rem] opacity-80 mt-0.5">{s.short}</div>
              </div>
            </div>
          </div>
        </a>
      ))}
    </div>
  );
}
