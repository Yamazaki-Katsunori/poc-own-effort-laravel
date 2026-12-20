'use client';

import { Button } from '@/components/ui/button';
import { CardContent, CardFooter } from '@/components/ui/card';
import {
  Field,
  FieldError,
  FieldGroup,
  FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import {
  InputGroup,
  InputGroupAddon,
  InputGroupButton,
  InputGroupInput,
} from '@/components/ui/input-group';
import { Eye, EyeOff } from 'lucide-react';
import { useState } from 'react';

import {
  loginSchema,
  type LoginFormValues,
} from '@/features/auth/schemas/schema';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { useLogin } from '@/features/auth/use-login';

export function LoginForm() {
  const [showPassword, setShowPassword] = useState(false);
  const { submitLogin, isPending, isError, errorMessage } = useLogin();

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<LoginFormValues>({
    resolver: zodResolver(loginSchema),
    defaultValues: {
      email: '',
      password: '',
    },
  });

  return (
    <form className="space-y-6" onSubmit={handleSubmit(submitLogin)} noValidate>
      <CardContent>
        {isError && (
          <div className="bg-destructive/15 text-destructive rounded-md p-3 text-sm">
            {errorMessage}
          </div>
        )}
        <FieldGroup>
          <Field data-invalid={!!errors.email}>
            <FieldLabel htmlFor="email">メールアドレス</FieldLabel>
            <Input
              type="email"
              id="email"
              placeholder="メールアドレスを入力してください"
              {...register('email')}
            />
            {errors.email && <FieldError>{errors.email.message}</FieldError>}
          </Field>

          <Field data-invalid={!!errors.password}>
            <FieldLabel htmlFor="password">パスワード</FieldLabel>
            <InputGroup>
              <InputGroupInput
                type={showPassword ? 'text' : 'password'}
                id="password"
                placeholder="パスワードを入力してください"
                {...register('password')}
              />
              <InputGroupAddon align={'inline-end'}>
                <InputGroupButton
                  type="button"
                  size={'icon-xs'}
                  onClick={() => setShowPassword(!showPassword)}
                  aria-label={
                    showPassword ? 'パスワードを隠す' : 'パスワードを表示'
                  }
                >
                  {showPassword ? <EyeOff /> : <Eye />}
                </InputGroupButton>
              </InputGroupAddon>
            </InputGroup>
            {errors.password && (
              <FieldError>{errors.password.message}</FieldError>
            )}
          </Field>
        </FieldGroup>
      </CardContent>
      <CardFooter className="p-4">
        <Button
          type="submit"
          className={''}
          variant={'default'}
          disabled={isPending}
        >
          {isPending ? 'ログイン中...' : 'ログイン'}
        </Button>
      </CardFooter>
    </form>
  );
}
