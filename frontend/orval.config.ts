import { defineConfig } from 'orval';

export default defineConfig({
  api: {
    input: {
      // frontend/ から見たプロジェクトルートの docs/api/openapi.json
      target: '../docs/api/openapi.json',
    },
    output: {
      mode: 'tags-split',
      target: './shared/api/generated/endpoints',
      schemas: './shared/api/generated/schemas',
      client: 'react-query',
      httpClient: 'fetch',
      clean: true,
      override: {
        mutator: {
          path: './shared/api/custom-fetch.ts',
          name: 'customFetch',
        },
        query: {
          version: 5,
        },
        fetch: {
          // レスポンスデータ型を直接返す（{ data, status, headers } でラップしない）
          includeHttpResponseReturnType: false,
        },
      },
    },
  },
});
