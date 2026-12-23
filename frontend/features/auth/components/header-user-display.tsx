'use client';

import { useMe } from '@/features/auth/use-me';

export function HeaderUserDisplay() {
  const { data: user, isLoading } = useMe();

  if (isLoading) {
    return <span className="text-muted-foreground text-sm">読み込み中...</span>;
  }

  if (!user) {
    return null;
  }

  return (
    <span className="text-foreground text-sm font-medium">{user.name}</span>
  );
}
