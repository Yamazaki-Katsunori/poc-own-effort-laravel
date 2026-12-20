'use client';

import { Button } from '@/components/ui/button';
import { useLogout } from '@/features/auth/use-logout';

export function LogoutButton() {
  const { logout, isPending } = useLogout();

  return (
    <Button variant="outline" onClick={logout} disabled={isPending}>
      {isPending ? 'ログアウト中...' : 'ログアウト'}
    </Button>
  );
}
