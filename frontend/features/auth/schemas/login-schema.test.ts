import { describe, expect, it } from 'vitest';
import { loginSchema } from '@/features/auth/schemas/schema';

describe('loginSchema', () => {
  it('正しいメールアドレスとパスワードの場合はバリデーションを通過する', () => {
    const result = loginSchema.safeParse({
      email: 'test@example.com',
      password: 'password123',
    });

    expect(result.success).toBe(true);
  });

  it('メールアドレスが空または不正な形式の場合はエラーになる', () => {
    const emptyResult = loginSchema.safeParse({
      email: '',
      password: 'password123',
    });
    expect(emptyResult.success).toBe(false);

    const invalidFormatResult = loginSchema.safeParse({
      email: 'invalid-email',
      password: 'password123',
    });
    expect(invalidFormatResult.success).toBe(false);
  });

  it('パスワードが8文字未満の場合はエラーになる', () => {
    const result = loginSchema.safeParse({
      email: 'test@example.com',
      password: '1234567', // 7文字
    });

    expect(result.success).toBe(false);
  });
});
