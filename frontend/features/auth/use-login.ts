import { useMutation } from '@tanstack/react-query';
import { LoginFormValues } from '@/features/auth/schemas/schema';
import { loginApi } from '@/features/auth/api';
import { useRouter } from 'next/navigation';

// TODO: ログインカスタムHook
export function useLogin() {
  const router = useRouter();

  const mutation = useMutation({
    mutationFn: loginApi,
    onSuccess: (result) => {
      console.log('ログイン成功: ', result);

      // router.refresh();
      router.push('/home');
    },
    onError: (result) => {
      console.log('ログイン失敗: ', result);
    },
  });

  const submitLogin = async (data: LoginFormValues) => {
    mutation.mutate(data);
  };

  return {
    submitLogin,
    isPending: mutation.isPending,
    isError: mutation.isError,
    errorMessage:
      mutation.error instanceof Error
        ? mutation.error.message
        : '予期せぬエラーが発生しました',
  };
}
