import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import * as authApi from '@/features/auth/api';
import { LoginForm } from '@/features/auth/components/login-form';

// 1. next/navigation の useRouter をモック化
const mockPush = vi.fn();
vi.mock('next/navigation', () => ({
  useRouter: () => ({
    push: mockPush,
  }),
}));

// 2. API通信関数（loginApi）をスパイ（監視・モック化）
const loginApiSpy = vi.spyOn(authApi, 'loginApi');

// 3. テストごとに新しい QueryClient でラップするヘルパー関数
function renderWithQueryClient(ui: React.ReactElement) {
  const queryClient = new QueryClient({
    defaultOptions: {
      mutations: { retry: false },
    },
  });
  return render(
    <QueryClientProvider client={queryClient}>{ui}</QueryClientProvider>
  );
}

describe('LoginForm', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('未入力のまま送信するとバリデーションエラーが表示され、APIは呼ばれない', async () => {
    const user = userEvent.setup();
    renderWithQueryClient(<LoginForm />);

    await user.click(screen.getByRole('button', { name: 'ログイン' }));

    expect(
      await screen.findByText('メールアドレス形式で入力してください')
    ).toBeInTheDocument();
    expect(
      await screen.findByText('パスワードを入力してください')
    ).toBeInTheDocument();
    expect(loginApiSpy).not.toHaveBeenCalled();
  });

  it('パスワード表示切替ボタンを押すと入力欄の type が切り替わる', async () => {
    const user = userEvent.setup();
    renderWithQueryClient(<LoginForm />);

    const passwordInput = screen.getByLabelText('パスワード');
    expect(passwordInput).toHaveAttribute('type', 'password');

    // 「パスワードを表示」ボタンをクリック
    await user.click(screen.getByRole('button', { name: 'パスワードを表示' }));
    expect(passwordInput).toHaveAttribute('type', 'text');

    // 再度クリックで非表示に戻る
    await user.click(screen.getByRole('button', { name: 'パスワードを隠す' }));
    expect(passwordInput).toHaveAttribute('type', 'password');
  });

  it('正しい情報を入力してログインに成功すると /home へ遷移する', async () => {
    const user = userEvent.setup();
    loginApiSpy.mockResolvedValueOnce({
      user: { id: '1', name: 'テストユーザー', email: 'test@example.com' },
      token: 'mock-jwt-token-xyz',
    });

    renderWithQueryClient(<LoginForm />);

    await user.type(
      screen.getByLabelText('メールアドレス'),
      'test@example.com'
    );
    await user.type(screen.getByLabelText('パスワード'), 'password');
    await user.click(screen.getByRole('button', { name: 'ログイン' }));

    await waitFor(() => {
      expect(loginApiSpy).toHaveBeenCalledWith(
        {
          email: 'test@example.com',
          password: 'password',
        },
        expect.anything()
      );
      expect(mockPush).toHaveBeenCalledWith('/home');
    });
  });

  it('API が認証エラーを返した場合はエラーメッセージが画面に表示される', async () => {
    const user = userEvent.setup();
    loginApiSpy.mockRejectedValueOnce(
      new Error('メールアドレスまたはパスワードが正しくありません')
    );

    renderWithQueryClient(<LoginForm />);

    await user.type(
      screen.getByLabelText('メールアドレス'),
      'wrong@example.com'
    );
    await user.type(screen.getByLabelText('パスワード'), 'password123');
    await user.click(screen.getByRole('button', { name: 'ログイン' }));

    expect(
      await screen.findByText(
        'メールアドレスまたはパスワードが正しくありません'
      )
    ).toBeInTheDocument();
    expect(mockPush).not.toHaveBeenCalled();
  });
});
