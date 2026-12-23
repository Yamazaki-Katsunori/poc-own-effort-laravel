import { useQuery } from '@tanstack/react-query';
import { proxyFetch } from '@/shared/lib/api-client';
import type { MeUserValues } from '@/features/auth/schemas/schema';

export const meQueryKey = ['auth', 'me'] as const;

export function useMe() {
  return useQuery({
    queryKey: meQueryKey,
    queryFn: () => proxyFetch<MeUserValues>('/me'),
    staleTime: 5 * 60 * 1000, // 5分間はキャッシュを再利用
  });
}
