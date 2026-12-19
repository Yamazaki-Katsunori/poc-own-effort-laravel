import { NextRequest, NextResponse } from 'next/server';

// 未ログインでもアクセス可能なpath定義
const PUBLIC_PATHS = ['/login'];

export function proxy(request: NextRequest) {
  const { pathname } = request.nextUrl;

  // CookieからJWTトークンを取得
  const token = request.cookies.get('access_token')?.value;
  const isAuthenticated = Boolean(token);

  const isPublicPath = PUBLIC_PATHS.some((path) => pathname.startsWith(path));

  // 1, 未ログイン状態で保護ページにアクセスした場合の処理 (/login 強制的に遷移)
  if (!isAuthenticated && !isPublicPath) {
    const loginUrl = new URL('/login', request.url);
    return NextResponse.redirect(loginUrl);
  }

  // 2, ログイン状態で /login にアクセスした場合の処理 (/home へ移動)
  if (isAuthenticated && isPublicPath) {
    const homeUrl = new URL('/home', request.url);
    return NextResponse.redirect(homeUrl);
  }

  // それ以外の場合はそのまま通過
  return NextResponse.next();
}

// proxy を適用するPath指定
export const config = {
  matcher: [
    '/((?!api|_next/static|_next/image|favicon.ico|.*\\.(?:svg|png|jpg|jpeg|gif|webp)$).*)',
  ],
};
