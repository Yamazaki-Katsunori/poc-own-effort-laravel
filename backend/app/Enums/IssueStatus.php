<?php

namespace App\Enums;

enum IssueStatus: int
{
    case Todo = 1;       // 未対応
    case InProgress = 2; // 対応中
    case Done = 3;       // 対応完了
    case Pending = 4;    // 保留
}
