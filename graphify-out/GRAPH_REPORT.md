# Graph Report - barang_hilang  (2026-12-03)

## Corpus Check
- 66 files · ~13,708 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 20 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)
- WARNING: 20 of 87 files seen (23%) have no supported extractor and are missing from this graph entirely. It may look complete while representing only part of the codebase.

## Summary
- 315 nodes · 405 edges · 42 communities (11 shown, 31 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 1 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `fca1f90c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- Illuminate\Http\Request
- composer.json
- User
- package.json
- LoginHistory
- bootstrap/app.php
- require-dev
- README.md
- config
- AppServiceProvider
- TestCase
- Laravel Application
- AdminOnly.php
- Laravel Application
- ExampleTest
- layouts.admin
- lengkapi.blade.php
- login.blade.php
- lupa-sandi-baru.blade.php
- lupa-sandi.blade.php
- lupa-sandi-kode.blade.php
- otp.blade.php
- pencarian/index.blade.php
- profil.blade.php
- pengaturan/index.blade.php
- edit.blade.php
- profil/index.blade.php
- welcome.blade.php

## God Nodes (most connected - your core abstractions)
1. `User` - 16 edges
2. `AuthController` - 15 edges
3. `PasswordResetController` - 11 edges
4. `scripts` - 9 edges
5. `require-dev` - 8 edges
6. `SearchController` - 7 edges
7. `SettingsController` - 7 edges
8. `Controller` - 6 edges
9. `ProfileController` - 6 edges
10. `LoginHistory` - 5 edges

## Surprising Connections (you probably didn't know these)
- `AuthController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AuthController.php → app/Http/Controllers/Controller.php
- `PasswordResetController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/PasswordResetController.php → app/Http/Controllers/Controller.php
- `ProfileController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/ProfileController.php → app/Http/Controllers/Controller.php
- `SearchController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/SearchController.php → app/Http/Controllers/Controller.php
- `SettingsController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/SettingsController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (42 total, 31 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (20): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+12 more)

### Community 1 - "Illuminate\Http\Request"
Cohesion: 0.07
Nodes (6): AuthController, Controller, PasswordResetController, ProfileController, SearchController, SettingsController

### Community 2 - "composer.json"
Cohesion: 0.06
Nodes (33): autoload, autoload-dev, psr-4, psr-4, description, extra, laravel, keywords (+25 more)

### Community 3 - "User"
Cohesion: 0.10
Nodes (3): User, UserFactory, DatabaseSeeder

### Community 4 - "package.json"
Cohesion: 0.13
Nodes (20): devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^8.0.0, optionalDependencies, @laravel/multiplex@^0.4.1 (+12 more)

### Community 7 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 8 - "require-dev"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 9 - "README.md"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 10 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 14 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 16 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

## Knowledge Gaps
- **13 isolated node(s):** `layouts.admin`, `layouts.auth`, `layouts.auth`, `layouts.auth`, `layouts.auth` (+8 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 157 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **31 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `Illuminate\Database\Schema\Blueprint`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.071) - this node is a cross-community bridge._
- **What connects `layouts.admin`, `layouts.auth`, `layouts.auth` to the rest of the system?**
  _13 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.06038961038961039 - nodes in this community are weakly interconnected._
- **Why does `AuthController` connect `Illuminate\Http\Request` to `web.php`?**
  _High betweenness centrality (0.020) - this node is a cross-community bridge._
- **Should `Illuminate\Http\Request` be split into smaller, more focused modules?**
  _Cohesion score 0.07137254901960784 - nodes in this community are weakly interconnected._
- **Why does `SearchController` connect `Illuminate\Http\Request` to `Illuminate\Database\Schema\Blueprint`, `LoginHistory`, `web.php`?**
  _High betweenness centrality (0.013) - this node is a cross-community bridge._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.058823529411764705 - nodes in this community are weakly interconnected._