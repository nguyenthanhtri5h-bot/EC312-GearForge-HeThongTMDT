import { useEffect, useState } from 'react';

type DataConnection = EventTarget & { readonly saveData?: boolean };

export function useHeroVideoPreview(): boolean {
  const [showPreview, setShowPreview] = useState(false);

  useEffect(() => {
    const posterOnly = window.matchMedia('(max-width: 768px), (prefers-reduced-motion: reduce)');
    const connection = (navigator as Navigator & { connection?: DataConnection }).connection;
    const updatePreview = () => setShowPreview(!posterOnly.matches && !connection?.saveData);

    posterOnly.addEventListener('change', updatePreview);
    connection?.addEventListener('change', updatePreview);
    updatePreview();

    return () => {
      posterOnly.removeEventListener('change', updatePreview);
      connection?.removeEventListener('change', updatePreview);
    };
  }, []);

  return showPreview;
}
