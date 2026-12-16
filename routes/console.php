<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('skillbridge:welcome', function () {
    $this->info('SkillBridge is ready.');
})->purpose('Check that SkillBridge is installed correctly');

Schedule::command('model:prune')->daily();
