'use client';

import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { FolderKanban, Folders, Home, Settings } from 'lucide-react';
import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from '@/components/ui/sidebar';

// メニュー項目の定義（必要に応じて増減してください）
const NAV_ITEMS = [
  {
    title: 'ホーム',
    href: '/home',
    icon: Home,
  },
  {
    title: 'プロジェクト一覧',
    href: '/projects',
    icon: Folders,
  },
  {
    title: '設定',
    href: '/settings',
    icon: Settings,
  },
];

export function AppSidebar() {
  const pathname = usePathname();

  return (
    <Sidebar collapsible="icon">
      {/* サイドバー上部：アプリ名やロゴ */}
      <SidebarHeader className="flex h-14 flex-row items-center border-b px-4">
        <div className="flex items-center gap-2">
          <FolderKanban className="size-5 shrink-0" />
          <span className="text-lg font-bold tracking-tight group-data-[collapsible=icon]:hidden">
            Own Effort
          </span>
        </div>
      </SidebarHeader>

      {/* サイドバー中央：ナビゲーションメニュー */}
      <SidebarContent>
        <SidebarGroup>
          <SidebarGroupLabel>メニュー</SidebarGroupLabel>
          <SidebarGroupContent>
            <SidebarMenu>
              {NAV_ITEMS.map((item) => {
                // 現在のパスと一致していたらアクティブ状態にする
                const isActive = pathname === item.href;

                return (
                  <SidebarMenuItem key={item.href}>
                    <SidebarMenuButton
                      isActive={isActive}
                      render={<Link href={item.href} />}
                    >
                      <item.icon />
                      <span>{item.title}</span>
                    </SidebarMenuButton>
                  </SidebarMenuItem>
                );
              })}
            </SidebarMenu>
          </SidebarGroupContent>
        </SidebarGroup>
      </SidebarContent>
    </Sidebar>
  );
}
