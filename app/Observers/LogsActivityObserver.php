<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Generic activity logger — attached to the key models (Member, Contribution,
 * Pledge, Event) in AppServiceProvider::boot(). Keeps a lightweight audit trail
 * of who created/changed/removed what, viewable by super-admins under
 * "Activity Log". Deliberately model-agnostic so it can be reused for any
 * Eloquent model without duplicating logging code per-controller.
 */
class LogsActivityObserver
{
    public function created(Model $model): void
    {
        ActivityLog::record('created', $model, $this->label($model));
    }

    public function updated(Model $model): void
    {
        ActivityLog::record('updated', $model, $this->label($model));
    }

    public function deleted(Model $model): void
    {
        ActivityLog::record('deleted', $model, $this->label($model));
    }

    public function restored(Model $model): void
    {
        ActivityLog::record('restored', $model, $this->label($model));
    }

    protected function label(Model $model): string
    {
        return $model->name
            ?? $model->title
            ?? $model->purpose
            ?? class_basename($model) . ' #' . $model->getKey();
    }
}
