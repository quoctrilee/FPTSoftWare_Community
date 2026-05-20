# FPT Community

A modern social media platform built with Laravel and Vite, designed to foster community engagement and connection among FPT members.

## About

FPT Community is a feature-rich social platform that enables users to:
- Create and share posts with the community
- Engage through comments and replies
- Like and react to content
- Follow other community members
- Stay updated with real-time notifications
- Track post views and interactions

## Features

### Core Features
- **Posts & Content**: Create, edit, and delete posts with rich content support
- **Comments & Replies**: Threaded comment system with parent-child relationships
- **Follows**: Build your network by following other community members
- **Likes**: Express appreciation for content
- **Notifications**: Real-time notification system for interactions
- **View Tracking**: Track which users have viewed your posts
- **User Profiles**: Customize your profile and manage your presence

### Technical Stack
- **Backend**: Laravel 11+
- **Frontend**: Vue.js with Vite
- **Styling**: Tailwind CSS
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel built-in authentication
- **Queue System**: For handling background jobs and notifications

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL 5.7+ or PostgreSQL 10+

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd FPT-Community
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Start development server**
   ```bash
   php artisan serve
   npm run dev
   ```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # Application controllers
│   └── Middleware/      # Request middleware
├── Models/              # Eloquent models
│   ├── User.php
│   ├── Post.php
│   ├── Comment.php
│   ├── Follow.php
│   ├── Like.php
│   ├── Notification.php
│   └── ViewedPost.php
└── Services/            # Business logic services
    └── PostService.php

database/
├── migrations/          # Database schema
├── factories/           # Model factories for testing
└── seeders/             # Database seeders

resources/
├── css/                 # Tailwind styles
├── js/                  # Vue.js components
└── views/               # Blade templates

routes/
└── web.php              # Web routes

tests/                   # PHPUnit tests
```

## Database Schema

### Main Tables
- **users**: User accounts and profiles
- **posts**: Community posts
- **comments**: Comments with parent_id for threading
- **follows**: User follow relationships
- **likes**: Content likes
- **notifications**: User notifications
- **viewed_posts**: Post view tracking
- **sessions**: User sessions

## API Endpoints

Key routes are defined in [routes/web.php](routes/web.php). Main endpoints include:
- Posts management
- Comments system
- User follows
- Notifications

## Notifications

The notification system includes:
- Real-time updates for new interactions
- Database-driven notifications
- Background job processing
- Event broadcasting support

See [NOTIFICATION_SYSTEM.md](NOTIFICATION_SYSTEM.md) for detailed documentation.

## Development

### Running Tests
```bash
php artisan test
```

### Database Management
```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Rollback migrations
php artisan migrate:rollback
```

### Queue Management
```bash
# Start queue worker
php artisan queue:work
```

## Contributing

We welcome contributions! Please follow these steps:
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
