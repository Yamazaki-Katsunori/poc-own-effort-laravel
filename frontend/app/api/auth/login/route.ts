import { NextResponse } from 'next/server';
import type {
  AuthLogin401,
  LoginRequest,
  LoginResource,
  ValidationExceptionResponse,
} from '@/shared/api/generated/schemas';

const API_BASE_URL = process.env.API_BASE_URL ?? 'http://backend:8000';

type LoginErrorResponse = Partial<ValidationExceptionResponse & AuthLogin401>;

export async function POST(request: Request) {
  try {
    const body = (await request.json()) as LoginRequest;

    // 1. Laravel サーバーへログインリクエストを転送
    const laravelRes = await fetch(`${API_BASE_URL}/api/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(body),
    });

    // 2. 認証失敗（401）やバリデーションエラー（422）の場合はそのままステータスとメッセージを返す
    if (!laravelRes.ok) {
      const errorData = (await laravelRes
        .json()
        .catch(() => ({}))) as LoginErrorResponse;

      return NextResponse.json(
        {
          message: errorData.message ?? 'ログインに失敗しました',
          errors: errorData.errors,
        },
        { status: laravelRes.status }
      );
    }

    const data = (await laravelRes.json()) as LoginResource;

    // 3. 成功時：ユーザー情報だけをレスポンスボディに入れ、トークンは HttpOnly Cookie に格納
    const response = NextResponse.json({ user: data.user }, { status: 200 });

    response.cookies.set('access_token', data.token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'lax',
      path: '/',
      maxAge: 60 * 60 * 24, // 24時間
    });

    return response;
  } catch (error) {
    console.error('Login BFF Error:', error);
    return NextResponse.json(
      { message: 'サーバーとの通信に失敗しました' },
      { status: 500 }
    );
  }
}
