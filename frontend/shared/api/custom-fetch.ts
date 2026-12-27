export class ApiError extends Error {
  constructor(
    public status: number,
    public statusText: string,
    public data: unknown
  ) {
    super(`API Error: ${status} ${statusText}`);
    this.name = 'ApiError';
  }
}

export const customFetch = async <T>(
  url: string,
  options?: RequestInit
): Promise<T> => {
  // OpenAPI上のパス ("/me" や "/api/me") を Next.js の BFF プロキシ ("/api/proxy/me") に統一変換
  const normalizedPath = url.replace(/^\/api(?=\/)/, '');
  const proxyUrl = normalizedPath.startsWith('/api/proxy/')
    ? normalizedPath
    : `/api/proxy${normalizedPath.startsWith('/') ? '' : '/'}${normalizedPath}`;

  const response = await fetch(proxyUrl, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...options?.headers,
    },
  });

  if (!response.ok) {
    const errorData = await response.json().catch(() => null);
    throw new ApiError(response.status, response.statusText, errorData);
  }

  if (response.status === 204) {
    return undefined as T;
  }

  return response.json() as Promise<T>;
};
