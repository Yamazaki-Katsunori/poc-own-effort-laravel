import { LoginFormValues } from '@/features/auth/schemas/schema';

export type LoginResponse = {
  user: {
    id: string;
    name: string;
    email: string;
  };
  token: string;
};

//TODO: ログインAPI
export async function loginApi(data: LoginFormValues): Promise<LoginResponse> {
  // 将来バックエンドが完成したら、ここを環境変数（process.env.NEXT_PUBLIC_API_URL など）に差し替える
  const response = await fetch('/api/auth/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const errorData = await response.json().catch(() => ({}));
    throw new Error(errorData.message || 'ログインに失敗しました');
  }

  return response.json();
}

// TODO: ログアウトAPI
export async function logoutApi(): Promise<void> {
  const response = await fetch('/api/auth/logout', {
    method: 'POST',
  });

  if (!response.ok) {
    throw new Error('ログアウトに失敗しました');
  }
}
