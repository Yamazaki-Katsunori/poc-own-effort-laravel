import { NextResponse } from 'next/server';

export async function POST(request: Request) {
  await new Promise((resolve) => setTimeout(resolve, 800));

  const body = await request.json();
  const { email, password } = body;

  // TODO: FEのテスト用の簡易認証チェック
  if (email == 'test@example.com' && password === 'password') {
    const response = NextResponse.json(
      {
        user: { id: '1', name: 'テストユーザー', email },
        token: 'mock-jwt-token-xyz',
      },
      { status: 200 }
    );

    // proxy.ts から参照できるよう HttpOnly Cookie に JWT を保存
    response.cookies.set('access_token', 'mock-jwt-token-xyz', {
      httpOnly: true, // JSからのアクセスを禁止（XSS対策）
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'lax', // CSRF対策
      path: '/',
      maxAge: 60 * 60 * 24, // 24時間
    });

    return response;
  }

  //TODO: 認証失敗時
  return NextResponse.json(
    { message: 'メールアドレスまたはパスワードが正しくありません' },
    { status: 401 }
  );
}
