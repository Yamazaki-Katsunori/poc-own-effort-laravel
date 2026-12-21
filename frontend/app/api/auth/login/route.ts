import { NextResponse } from 'next/server';

const API_BASE_URL = process.env.API_BASE_URL ?? 'http://backend:8000';

export async function POST(request: Request) {
  try {
    const body = await request.json();

    // 1. Laravel サーバーへログインリクエストを転送
    const laravelRes = await fetch(`${API_BASE_URL}/api/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(body),
    });

    const data = await laravelRes.json();

    // 2. 認証失敗（401）やバリデーションエラー（422）の場合はそのままステータスとメッセージを返す
    if (!laravelRes.ok) {
      return NextResponse.json(
        {
          message: data.message ?? 'ログインに失敗しました',
          errors: data.errors,
        },
        { status: laravelRes.status }
      );
    }

    // 3. 成功時：ユーザー情報だけをレスポンスボディに入れ、トークンは HttpOnly Cookie に格納
    const response = NextResponse.json({ user: data.user }, { status: 200 });

    response.cookies.set('access_token', data.token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'lax',
      path: '/',
      maxAge: 60 * 60 * 24, // 24時間
    });

    console.debug(
      `response.cookies.get: ${response.cookies.get('access_token')}`
    );

    return response;
  } catch (error) {
    console.error('Login BFF Error:', error);
    return NextResponse.json(
      { message: 'サーバーとの通信に失敗しました' },
      { status: 500 }
    );
  }
}
