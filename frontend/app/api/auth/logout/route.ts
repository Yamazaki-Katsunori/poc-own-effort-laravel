import { cookies } from 'next/headers';
import { NextResponse } from 'next/server';

const API_BASE_URL = process.env.API_BASE_URL ?? 'http://backend:8000';

export async function POST() {
  try {
    const cookieStore = await cookies();
    const token = cookieStore.get('access_token')?.value;

    // 1. トークンが存在すれば Laravel 側でもトークンを無効化（削除）する
    if (token) {
      await fetch(`${API_BASE_URL}/api/logout`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token}`,
        },
      }).catch((err) => {
        // Laravel 側で既に期限切れ等の場合でも、フロント側の Cookie 削除は続行する
        console.warn('Laravel logout request warning:', err);
      });
    }

    // 2. ブラウザ側の Cookie を削除してレスポンスを返す
    const response = NextResponse.json(
      { message: 'ログアウトしました' },
      { status: 200 }
    );
    response.cookies.delete('access_token');

    return response;
  } catch (error) {
    console.error('Logout BFF Error:', error);
    return NextResponse.json(
      { message: 'ログアウト処理中にエラーが発生しました' },
      { status: 500 }
    );
  }
}
