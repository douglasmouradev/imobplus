<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('model:prune')->daily();
Schedule::command('cache:prune-stale-tags')->hourly();
Schedule::command('imob:backup')->dailyAt('03:00');
Schedule::command('imob:prune-backups')->dailyAt('03:30');
Schedule::command('imob:verify-domains')->hourly();
Schedule::command('imob:send-trial-reminders')->dailyAt('09:00');
Schedule::command('imob:send-visita-reminders')->dailyAt('08:00');
Schedule::command('imob:send-weekly-summaries')->weeklyOn(1, '08:30');
Schedule::command('imob:alert-stale-leads')->twiceDaily(9, 15);
Schedule::command('imob:run-lead-automations')->twiceDaily(10, 16);
Schedule::command('imob:sync-portals')->dailyAt('04:00');
Schedule::command('imob:prune-ai-logs')->weeklyOn(0, '05:00');
Schedule::command('imob:prune-inactive-leads')->monthlyOn(1, '04:00');
