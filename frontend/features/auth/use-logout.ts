'use client';

import { useRouter } from 'next/navigation';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { logoutApi } from '@/features/auth/api';

export function useLogout() {
  const router = useRouter();
  const queryClient = useQueryClient();

  const mutation = useMutation({
    mutationFn: logoutApi,
    onSuccess: () => {
      // ログイン中に取得したキャッシュをすべてクリア
      queryClient.clear();
      // ログイン画面へ遷移し、サーバー側の状態を最新化
      router.push('/login');
      router.refresh();
    },
  });

  return {
    logout: () => mutation.mutate(),
    isPending: mutation.isPending,
  };
}
