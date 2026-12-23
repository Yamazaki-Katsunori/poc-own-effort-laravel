import { cookies } from 'next/headers';
import { NextRequest, NextResponse } from 'next/server';

const BACKEND_API_URL = process.env.BACKEND_API_URL ?? 'http://web/api';
const ACCESS_TOKEN_COOKIE_NAME = 'access_token';

type RouteContext = {
  params: Promise<{ path: string[] }>;
};

async function handleProxy(
  request: NextRequest,
  context: RouteContext
): Promise<NextResponse> {
  const cookieStore = await cookies();
  const token = cookieStore.get(ACCESS_TOKEN_COOKIE_NAME)?.value;

  if (!token) {
    return NextResponse.json({ message: 'Unauthenticated.' }, { status: 401 });
  }

  const { path } = await context.params;
  const targetPath = path.join('/');
  const searchParams = request.nextUrl.searchParams.toString();
  const targetUrl = `${BACKEND_API_URL}/${targetPath}${searchParams ? `?${searchParams}` : ''}`;

  const headers = new Headers({
    Accept: 'application/json',
    Authorization: `Bearer ${token}`,
  });

  const contentType = request.headers.get('content-type');
  if (contentType) {
    headers.set('Content-Type', contentType);
  }

  const hasBody = !['GET', 'HEAD'].includes(request.method);
  const body = hasBody ? await request.text() : undefined;

  const backendResponse = await fetch(targetUrl, {
    method: request.method,
    headers,
    body,
    cache: 'no-store',
  });

  // 204 No Content 等のボディなしレスポンス対応
  if (backendResponse.status === 204) {
    return new NextResponse(null, { status: 204 });
  }

  const responseText = await backendResponse.text();
  const response = new NextResponse(responseText, {
    status: backendResponse.status,
    headers: {
      'Content-Type':
        backendResponse.headers.get('content-type') ?? 'application/json',
    },
  });

  // Laravel 側でトークン失効(401)していた場合、古い Cookie を削除しておく
  if (backendResponse.status === 401) {
    response.cookies.delete(ACCESS_TOKEN_COOKIE_NAME);
  }

  return response;
}

export const GET = handleProxy;
export const POST = handleProxy;
export const PUT = handleProxy;
export const PATCH = handleProxy;
export const DELETE = handleProxy;
