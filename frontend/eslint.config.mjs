import { defineConfig, globalIgnores } from 'eslint/config';
import nextVitals from 'eslint-config-next/core-web-vitals';
import nextTs from 'eslint-config-next/typescript';
import prettier from 'eslint-config-prettier';

const eslintConfig = defineConfig([
  // Next.js・React・Core Web Vitals の推奨ルール
  ...nextVitals,
  // TypeScript 用の推奨ルール
  ...nextTs,
  // Prettier と競合する ESLint のフォーマットルールを無効化（必ず最後に配置）
  prettier,
  // 解析対象から除外するディレクトリ（Docker環境の .pnpm-store も除外）
  globalIgnores([
    '.next/**',
    'out/**',
    'build/**',
    'next-env.d.ts',
    '.pnpm-store/**',
  ]),
]);

export default eslintConfig;
