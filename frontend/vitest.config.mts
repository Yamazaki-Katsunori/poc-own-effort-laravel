import { defineConfig } from 'vitest/config';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [react()],
  resolve: {
    // プラグイン不要で tsconfig.json の @/ パスを解決
    tsconfigPaths: true,
  },
  test: {
    environment: 'jsdom',
    globals: true,
    setupFiles: ['./vitest.setup.ts'],
    // .pnpm-store をテスト検索対象から除外する
    exclude: ['**/node_modules/**', '**/.pnpm-store/**'],
  },
});
