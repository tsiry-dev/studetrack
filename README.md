app/
├── Models/
│   └── User.php
│
├── Modules/
│   ├── Wave/
│   │   ├── Actions/
│   │   ├── Contracts/
│   │   ├── DTOs/
│   │   ├── Enums/
│   │   ├── Events/
│   │   ├── Exceptions/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Requests/
│   │   │   └── Resources/
│   │   ├── Jobs/
│   │   ├── Listeners/
│   │   ├── Models/
│   │   ├── Policies/
│   │   ├── Providers/
│   │   ├── Repositories/
│   │   └── Services/
│   │
│   ├── Student/
│   ├── Attendance/
│   ├── Evaluation/
│   └── Technology/
│
└── Providers/
    └── AppServiceProvider.php


php artisan make:module-controller Wave ListWaveController
php artisan make:module-model Wave Wave
php artisan make:module-dto Wave CreateWaveDTO
php artisan make:module-request Wave StoreWave
php artisan make:module-resource Wave Wave
php artisan make:module-repository Wave Wave
php artisan make:module-policy Wave Wave
php artisan make:module-service Wave Wave
php artisan make:module-seeder Wave WaveCategorySeeder
php artisan db:seed --class="App\Modules\Category\Seeders\WaveCategorySeeder"

A faire:
# Job
php artisan make:module-job Wave SendWaveInvitation

# Events et Listeners
php artisan make:module-event Wave WaveCreated
php artisan make:module-listener Wave SendWaveCreatedNotification

php artisan make:module-test Wave WaveServiceTest

https://app.diagrams.net/#G11kUCZqdceLCsS9G2bcoqqj5Lu3C1RTD1#%7B%22pageId%22%3A%22rP0sRWePRDw5p1ylEkRB%22%7D

