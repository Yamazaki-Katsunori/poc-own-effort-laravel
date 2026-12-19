// TODO: ログイン後に遷移する仮のPage
import { LogoutButton } from '@/features/auth/components/logout-button';

export default function HomePage() {
  return (
    <div className="space-y-4 p-8">
      <h1 className="text-2xl font-bold">ホーム画面（ログイン後）</h1>
      <LogoutButton />
    </div>
  );
}
