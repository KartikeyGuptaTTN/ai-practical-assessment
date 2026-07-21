export function LoadingSkeleton() {
  return (
    <div className="animate-pulse space-y-3" aria-busy="true" aria-label="Loading">
      {Array.from({ length: 5 }).map((_, i) => (
        <div key={i} className="h-12 rounded-md bg-slate-200 dark:bg-slate-700" />
      ))}
    </div>
  );
}

export function DetailSkeleton() {
  return (
    <div className="animate-pulse space-y-4" aria-busy="true" aria-label="Loading ticket">
      <div className="h-8 w-2/3 rounded bg-slate-200 dark:bg-slate-700" />
      <div className="h-4 w-full rounded bg-slate-200 dark:bg-slate-700" />
      <div className="h-4 w-5/6 rounded bg-slate-200 dark:bg-slate-700" />
      <div className="mt-6 h-24 rounded bg-slate-200 dark:bg-slate-700" />
    </div>
  );
}
