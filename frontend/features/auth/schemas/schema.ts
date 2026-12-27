import { LoginRequest } from '@/shared/api/generated/schemas';
import { z } from 'zod';

export const loginSchema = z.object({
  email: z
    .email({ error: 'メールアドレス形式で入力してください' })
    .min(1, 'メールアドレスを入力してください'),

  password: z
    .string()
    .min(1, 'パスワードを入力してください')
    .min(8, 'パスワードは8文字以上で入力してください'),
}) satisfies z.ZodType<LoginRequest>;

// スキーマから TypeScript の型を自動生成
export type LoginFormValues = z.infer<typeof loginSchema>;
