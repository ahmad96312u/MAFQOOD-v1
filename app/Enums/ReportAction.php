<?php

namespace App\Enums;

use App\Models\Admin;
use App\Models\Item;
use App\Models\Report;

enum ReportAction: string
{
    case HideItem = 'hide_item';
    case DeleteItem = 'delete_item';
    case Dismiss = 'dismiss';

    public function itemAbility(): ?string
    {
        return match ($this) {
            self::HideItem => 'items.update', self::DeleteItem => 'items.delete', self::Dismiss => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::HideItem => __('interface.hide_item'), self::DeleteItem => __('interface.delete_item'), self::Dismiss => __('interface.dismiss_report'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::HideItem => 'fa-eye-slash', self::DeleteItem => 'fa-trash', self::Dismiss => 'fa-times',
        };
    }

    public function canBeUsedBy(Admin $admin, Report $report): bool
    {
        return $report->status === 'pending' && $admin->can('reports.update')
            && ($this->itemAbility() === null || ($admin->can($this->itemAbility()) && $report->reportable instanceof Item));
    }
}
