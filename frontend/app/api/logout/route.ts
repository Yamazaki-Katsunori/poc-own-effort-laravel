import { NextResponse } from 'next/server';

export async function POST() {
  const response = NextResponse.json(
    { message: 'ログアウトしました' },
    { status: 200 }
  );

  // access_token Cookie を削除
  response.cookies.delete('access_token');

  return response;
}
