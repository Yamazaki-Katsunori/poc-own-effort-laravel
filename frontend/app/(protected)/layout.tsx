import { SidebarProvider, SidebarTrigger } from '@/components/ui/sidebar';
import { HeaderUserDisplay } from '@/features/auth/components/header-user-display';
import { LogoutButton } from '@/features/auth/components/logout-button';
import { AppSidebar } from '@/shared/components/app-sidebar';

export default function ProtectedLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <SidebarProvider defaultOpen={false}>
      {/* 左側：サイドバー */}
      <AppSidebar />

      {/* 右側：メイン画面エリア */}
      <div className="flex min-h-screen flex-1 flex-col">
        {/* 上部ミニヘッダー（サイドバーの開閉ボタンを配置） */}
        <header className="flex h-14 items-center justify-between border-b px-4">
          <SidebarTrigger />
          <HeaderUserDisplay />
          <LogoutButton />
        </header>

        {/* 各ページ（app/(protected)/home/page.tsx 等）の中身 */}
        <main className="flex-1 p-6">{children}</main>
      </div>
    </SidebarProvider>
  );
}
