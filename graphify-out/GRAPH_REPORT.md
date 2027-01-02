# Graphify Report: Laravel Project Knowledge Graph

## Overview
- **Total nodes**: 496
- **Total edges**: 655
- **Unique source-target pairs**: 653
- **Duplicate/collapsed edges**: 2
- **Nodes with source_file**: 484/496
- **Dangling endpoint nodes (degree=1)**: 177
- **Nodes with degree=2**: 94

## Node Types
- **code**: 496

## Edge Confidence
- **EXTRACTED**: 655

## Hub Nodes (highest degree)
- **BelongsTo** (id:belongsto): degree=28, source_file=app/Models/ScheduleSlot.php
- **Request** (id:request): degree=28, source_file=app/Http/Controllers/Auth/PasswordResetLinkController.php
- **Model** (id:model): degree=24
- **HasMany** (id:hasmany): degree=24, source_file=app/Models/Room.php
- **RedirectResponse** (id:redirectresponse): degree=22, source_file=app/Http/Controllers/Auth/PasswordResetLinkController.php
- **Controller** (id:controller): degree=21
- **View** (id:view): degree=18, source_file=app/Http/Controllers/Auth/PasswordResetLinkController.php
- **unknown** (id:user): degree=17
- **unknown** (id:migration): degree=17
- **unknown** (id:blueprint): degree=17

## Dangling Endpoint Nodes (degree=1)
- **BaseTestCase** (id:basetestcase)
- **$schema** (id:five_center_package_schema) → package.json
- **private** (id:five_center_package_private) → package.json
- **type** (id:five_center_package_type) → package.json
- **build** (id:five_center_package_scripts_build) → package.json
- **dev** (id:five_center_package_scripts_dev) → package.json
- **unknown** (id:tailwindcss_forms)
- **unknown** (id:tailwindcss_vite)
- **unknown** (id:alpinejs)
- **unknown** (id:autoprefixer)
- **unknown** (id:axios)
- **unknown** (id:concurrently)
- **unknown** (id:laravel_vite_plugin)
- **unknown** (id:postcss)
- **unknown** (id:tailwindcss)
- **unknown** (id:vite)
- **ProfileTest.php** (id:c_users_hima_desktop_laravel_five_center_tests_feature_profiletest_php) → tests/Feature/ProfileTest.php
- **unknown** (id:track)
- **.run()** (id:seeders_trackseeder_trackseeder_run) → database/seeders/TrackSeeder.php
- **cache.php** (id:c_users_hima_desktop_laravel_five_center_config_cache_php) → config/cache.php

## Notes
- Graph built from AST extraction of 240 Laravel code files
- 496 unique nodes, 655 edges (2 duplicate edge pairs collapsed)
- Community detection not yet run; 177 dangling endpoint nodes identified
- Node source_file field restored in graph.json after manual fix

---