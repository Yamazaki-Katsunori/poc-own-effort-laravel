import {
  getMeQueryKey,
  useMe as useGeneratedMe,
} from '@/shared/api/generated/endpoints/me/me';

// 既存のキャッシュ無効化処理などで参照されている場合に備えて維持
export const meQueryKey = getMeQueryKey();

export function useMe() {
  return useGeneratedMe({
    query: {
      staleTime: 5 * 60 * 1000, // 5分間はキャッシュを再利用
    },
  });
}
