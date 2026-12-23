import { z } from 'zod';

export const loginSchema = z.object({
  email: z
    .email({ error: 'メールアドレス形式で入力してください' })
    .min(1, 'メールアドレスを入力してください'),

  password: z
    .string()
    .min(1, 'パスワードを入力してください')
    .min(8, 'パスワードは8文字以上で入力してください'),
});

// GET : /api/me schema
export const meUserSchema = z.object({
  uuid: z.string(),
  name: z.string(),
  email: z.string(),
  daily_working_hours: z.number(),
});

// スキーマから TypeScript の型を自動生成
export type LoginFormValues = z.infer<typeof loginSchema>;
export type MeUserValues = z.infer<typeof meUserSchema>;
