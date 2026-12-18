import { NextResponse } from 'next/server';

export async function POST(request: Request) {
  await new Promise((resolve) => setTimeout(resolve, 800));

  const body = await request.json();
  const { email, password } = body;

  // TODO: FEのテスト用の簡易認証チェック
  if (email == 'test@example.com' && password === 'password') {
    return NextResponse.json(
      {
        user: { id: '1', name: 'テストユーザー', email },
        token: 'mock-jwt-token-xyz',
      },
      { status: 200 }
    );
  }

  //TODO: 認証失敗時
  return NextResponse.json(
    { message: 'メールアドレスまたはパスワードが正しくありません' },
    { status: 401 }
  );
}
